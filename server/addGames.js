const fetch = require('node-fetch');
const fs = require('fs');
const path = require('path');

const SLOT_DEMO_PLAY_API_KEY = process.env.SLOT_DEMO_PLAY_API_KEY || '';
const config = (() => {
  try {
    return require('./config.js');
  } catch (_) {
    return null;
  }
})();

const disabledGames = [];

const OUT_GAMES = path.join(__dirname, 'b_games_all.json');
const OUT_DISABLED = path.join(__dirname, 'disabledGames.json');

const getSlotsLaunchToken = () =>
  process.env.SLOTSLAUNCH_TOKEN ||
  (config && config.config_site && config.config_site.slots && config.config_site.slots.slotslaunch && config.config_site.slots.slotslaunch.token) ||
  '';

const getSlotsLaunchOrigin = () =>
  process.env.SLOTSLAUNCH_ORIGIN ||
  (config && config.config_site && config.config_site.slots && config.config_site.slots.slotslaunch && config.config_site.slots.slotslaunch.origin) ||
  'casino-site.test';

const normalizeGame = (raw, source = 'unknown') => {
  const title = raw.title || raw.name || raw.game_name || raw.slug || '';
  const id = raw.id || raw.identifier || raw.game_id || raw.slug || '';
  const id2 = raw.name || raw.slug || raw.identifier2 || String(id);
  const producer = raw.producer || raw.provider || raw.category || raw.vendor || source;
  const image = raw.image || raw.image_url || raw.thumbnail || raw.thumb || raw.logo || '';

  if (!title || !id2) return null;

  return {
    title: String(title),
    identifier: String(id || id2),
    identifier2: String(id2),
    provider: String(producer),
    producer: String(producer),
    image: image ? String(image) : undefined,
    category: 'slots',
    feature_group: 'new'
  };
};

const dedupeGames = (games) => {
  const seen = new Set();
  const output = [];

  for (const game of games) {
    if (!game) continue;
    if (disabledGames.includes(game.identifier2) || disabledGames.includes(game.provider)) continue;

    const key = game.identifier2.toLowerCase();
    if (seen.has(key)) continue;
    seen.add(key);
    output.push(game);
  }

  return output;
};

const fetchSlotsLaunchGames = async () => {
  const token = getSlotsLaunchToken();
  if (!token) {
    console.log('[SlotsLaunch] Missing token. Set SLOTSLAUNCH_TOKEN or server/config.js config_site.slots.slotslaunch.token.');
    return [];
  }

  const origin = String(getSlotsLaunchOrigin() || '').trim();
  const originCandidates = [];
  if (origin) {
    originCandidates.push(origin);
    if (!/^https?:\/\//i.test(origin)) {
      originCandidates.push(`https://${origin}`);
      originCandidates.push(`http://${origin}`);
    }
  }
  if (originCandidates.length === 0) originCandidates.push('casino-site.test');

  const extractList = (json) => {
    if (!json) return [];
    if (Array.isArray(json)) return json;
    if (Array.isArray(json.data)) return json.data;
    if (json.message && Array.isArray(json.message.data)) return json.message.data;
    if (Array.isArray(json.games)) return json.games;
    if (json.data && json.data.data && Array.isArray(json.data.data)) return json.data.data;
    return [];
  };

  const all = [];
  let page = 1;
  let lastPage = 1;

  while (page <= lastPage) {
    const url = `https://slotslaunch.com/api/games?token=${encodeURIComponent(token)}&page=${page}&per_page=150&order_by=updated_at&order=desc&published=1`;
    let response = null;
    let json = null;
    let lastErr = null;
    let usedOrigin = originCandidates[0];

    for (const cand of originCandidates) {
      usedOrigin = cand;
      try {
        response = await fetch(url, {
          method: 'GET',
          headers: {
            Accept: 'application/json',
            'Content-Type': 'application/json',
            Origin: cand
          }
        });

        const txt = await response.text().catch(() => '');
        try { json = JSON.parse(txt); } catch (_) { json = null; }

        if (!response.ok) {
          lastErr = new Error(`SlotsLaunch API error (${response.status}): ${txt || 'request failed'}`);
          continue;
        }

        // ok response
        break;
      } catch (e) {
        lastErr = e;
      }
    }

    if (!response || !response.ok) {
      throw (lastErr || new Error('SlotsLaunch request failed.'));
    }

    const list = extractList(json);
    const metaTotal = Number(json?.meta?.total || 0) || 0;

    if (page === 1 && list.length === 0) {
      console.log(`[SlotsLaunch] API returned 0 games on page 1 (meta.total=${metaTotal}).`);
      console.log(`[SlotsLaunch] Debug: Origin header sent = "${usedOrigin}".`);
      console.log('[SlotsLaunch] If this stays at 0, verify:');
      console.log('  1) On SlotsLaunch token page, the "host" field matches EXACTLY this origin (no protocol, usually no port).');
      console.log('  2) Your token is an API token (not expired) and your plan allows API access.');
      console.log('  3) If you entered a host with protocol or port, set SLOTSLAUNCH_ORIGIN to that exact value.');
    }

    for (const item of list) {
      const id = item && item.id != null ? String(item.id) : '';
      if (!id) continue;

      all.push(
        normalizeGame(
          {
            title: item.name,
            id: `slotslaunch:${id}`,
            name: `slotslaunch:${id}`,
            identifier2: `slotslaunch:${id}`,
            producer: item.provider_slug || item.provider || 'SlotsLaunch',
            provider: item.provider_slug || item.provider || 'SlotsLaunch',
            image: item.thumb || ''
          },
          'SlotsLaunch'
        )
      );
    }

    lastPage = Number(json?.meta?.last_page || 1) || 1;
    page += 1;

    if (list.length === 0) break;
  }

  return all.filter(Boolean);
};

const fetchNordApiGames = async () => {
  const response = await fetch('https://nordapi.ee/api/v1/games/free', { method: 'GET' });
  const json = await response.json();
  const list = Array.isArray(json?.data) ? json.data : [];

  return list
    .map((item) =>
      normalizeGame(
        {
          title: item.title,
          id: item.id,
          name: item.name,
          category: item.category
        },
        'NordAPI'
      )
    )
    .filter(Boolean);
};

const fetchSlotDemoPlayGames = async () => {
  if (!SLOT_DEMO_PLAY_API_KEY) return [];

  const candidates = [
    'https://slotdemoplay.com/api/v1/slots',
    'https://api.slotdemoplay.com/api/v1/slots'
  ];

  for (const endpoint of candidates) {
    try {
      const response = await fetch(endpoint, {
        method: 'GET',
        headers: {
          Authorization: `Bearer ${SLOT_DEMO_PLAY_API_KEY}`,
          Accept: 'application/json'
        }
      });

      if (!response.ok) continue;

      const json = await response.json();
      const list = Array.isArray(json)
        ? json
        : Array.isArray(json?.data)
          ? json.data
          : Array.isArray(json?.slots)
            ? json.slots
            : [];

      if (!list.length) continue;

      return list
        .map((item) =>
          normalizeGame(
            {
              title: item.title || item.name,
              id: item.id || item.slug,
              name: item.slug || item.name,
              provider: item.provider || item.producer || 'SlotDemoPlay'
            },
            'SlotDemoPlay'
          )
        )
        .filter(Boolean);
    } catch (err) {
      // Try next candidate endpoint
    }
  }

  console.log('[SlotDemoPlay] API key set, but endpoint/data format did not match expected response.');
  return [];
};

const run = async () => {
  console.log(`Start time: ${new Date().toUTCString()}`);

  const allRawGames = [];

  try {
    const slGames = await fetchSlotsLaunchGames();
    allRawGames.push(...slGames);
    console.log(`[SlotsLaunch] Loaded ${slGames.length} games`);
  } catch (err) {
    console.log('[SlotsLaunch] Failed to load games:', err.message);
  }

  try {
    const nordGames = await fetchNordApiGames();
    allRawGames.push(...nordGames);
    console.log(`[NordAPI] Loaded ${nordGames.length} games`);
  } catch (err) {
    console.log('[NordAPI] Failed to load games:', err.message);
  }

  try {
    const slotDemoPlayGames = await fetchSlotDemoPlayGames();
    allRawGames.push(...slotDemoPlayGames);
    console.log(`[SlotDemoPlay] Loaded ${slotDemoPlayGames.length} games`);
  } catch (err) {
    console.log('[SlotDemoPlay] Failed to load games:', err.message);
  }

  const games = dedupeGames(allRawGames);

  // Never wipe out an existing catalog if upstream APIs fail.
  if (games.length === 0 && fs.existsSync(OUT_GAMES)) {
    const existing = fs.readFileSync(OUT_GAMES, 'utf8').trim();
    if (existing && existing !== '[]') {
      console.log('No games loaded from APIs. Keeping existing b_games_all.json.');
      fs.writeFileSync(OUT_DISABLED, JSON.stringify(disabledGames));
      return;
    }
  }

  fs.writeFileSync(OUT_GAMES, JSON.stringify(games));
  fs.writeFileSync(OUT_DISABLED, JSON.stringify(disabledGames));

  console.log(`Done! Total games available: ${games.length}`);
};

run();
