<link rel="stylesheet" type="text/css" href="/template/css/slots.css?v=12" />

<div class="home" style="padding-top: 10px;">
  <h2>Sportsbook</h2>
  <p>Live and pre-match odds powered by Odds-API.io</p>

  <div style="display:flex; gap:10px; flex-wrap:wrap; margin-bottom:12px;">
    <select id="sb_sport" style="height:38px; min-width:220px; background:#111; color:#fff; border:1px solid #2b2b2b; border-radius:4px; padding:0 8px;"></select>
    <button onclick="loadSportsbookEvents()" class="site-button black" style="height:38px;">Load Events</button>
  </div>

  <div class="table-container dice-table responsive" style="width:100%;">
    <div class="table-header">
      <div class="table-row">
        <div class="table-column text-left">Event</div>
        <div class="table-column text-left">Start</div>
        <div class="table-column text-left">League</div>
        <div class="table-column text-left">Odds</div>
      </div>
    </div>
    <div class="table-body" id="sportsbook_rows"></div>
  </div>
</div>

<script type="text/javascript">
  const SPORTSBOOK_BACKEND = `${window.location.protocol}//${window.location.hostname}:<?php echo $site['port']; ?>`;

  const sportsbookState = {
    sports: [],
    events: []
  };

  const safeText = (v) => String(v === undefined || v === null ? '' : v)
    .replaceAll('&', '&amp;')
    .replaceAll('<', '&lt;')
    .replaceAll('>', '&gt;')
    .replaceAll('"', '&quot;');

  const renderSports = () => {
    const select = document.getElementById('sb_sport');
    const sports = sportsbookState.sports;

    if (!sports.length) {
      select.innerHTML = '<option value="football">football</option>';
      return;
    }

    select.innerHTML = sports
      .map((s) => `<option value="${safeText(s.key || s.id || s.sport || 'football')}">${safeText(s.name || s.title || s.key || 'Unknown')}</option>`)
      .join('');
  };

  const extractEventBookmakers = (event) => {
    if (Array.isArray(event.bookmakers)) return event.bookmakers;
    if (Array.isArray(event.odds)) return event.odds;
    return [];
  };

  const renderEvents = () => {
    const container = document.getElementById('sportsbook_rows');
    const events = sportsbookState.events;

    if (!events.length) {
      container.innerHTML = '<div class="table-row"><div class="table-column text-left">No events yet. Click "Load Events".</div></div>';
      return;
    }

    container.innerHTML = events.map((event) => {
      const name = event.name || event.title || `${event.home_team || ''} vs ${event.away_team || ''}`.trim() || event.id || 'Unknown event';
      const start = event.commenceTime || event.start_time || event.starts_at || '';
      const league = event.league?.name || event.league || event.competition || event.sport || '';
      const bookmakers = extractEventBookmakers(event);
      const oddsPreview = bookmakers.length ? `${bookmakers.length} bookmakers` : 'Fetch odds';
      const eventId = event.id || event.eventId || event.event_id || '';

      return `
        <div class="table-row">
          <div class="table-column text-left">${safeText(name)}</div>
          <div class="table-column text-left">${safeText(start)}</div>
          <div class="table-column text-left">${safeText(league)}</div>
          <div class="table-column text-left">
            <button class="site-button black" style="height:30px; min-width:130px;" onclick="loadEventOdds('${safeText(eventId)}')">${safeText(oddsPreview)}</button>
          </div>
        </div>
      `;
    }).join('');
  };

  const loadSports = async () => {
    try {
      const response = await fetch(`${SPORTSBOOK_BACKEND}/backend/sportsbook/sports`);
      const data = await response.json();

      if (!response.ok) throw new Error(data.error || 'Failed to load sports');
      sportsbookState.sports = Array.isArray(data) ? data : (Array.isArray(data.data) ? data.data : []);
      renderSports();
    } catch (err) {
      document.getElementById('sportsbook_rows').innerHTML = `<div class="table-row"><div class="table-column text-left">Sports API error: ${safeText(err.message)}</div></div>`;
    }
  };

  const loadSportsbookEvents = async () => {
    const sport = document.getElementById('sb_sport').value || 'football';
    const rows = document.getElementById('sportsbook_rows');
    rows.innerHTML = '<div class="table-row"><div class="table-column text-left">Loading events...</div></div>';

    try {
      const response = await fetch(`${SPORTSBOOK_BACKEND}/backend/sportsbook/events?sport=${encodeURIComponent(sport)}&limit=20`);
      const data = await response.json();
      if (!response.ok) throw new Error(data.error || 'Failed to load events');

      sportsbookState.events = Array.isArray(data) ? data : (Array.isArray(data.data) ? data.data : []);
      renderEvents();
    } catch (err) {
      rows.innerHTML = `<div class="table-row"><div class="table-column text-left">Events API error: ${safeText(err.message)}</div></div>`;
    }
  };

  const loadEventOdds = async (eventId) => {
    if (!eventId) return;

    try {
      const response = await fetch(`${SPORTSBOOK_BACKEND}/backend/sportsbook/odds?eventId=${encodeURIComponent(eventId)}`);
      const data = await response.json();
      if (!response.ok) throw new Error(data.error || 'Failed to load odds');

      const bookmakers = Array.isArray(data?.bookmakers) ? data.bookmakers.length : Array.isArray(data?.odds) ? data.odds.length : 0;
      alert(`Odds loaded for event ${eventId} (${bookmakers} bookmakers).`);
    } catch (err) {
      alert(`Odds API error: ${err.message}`);
    }
  };

  $(document).ready(async () => {
    await loadSports();
    await loadSportsbookEvents();
  });
</script>
