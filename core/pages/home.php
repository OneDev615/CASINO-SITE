<?php
  $homeSliderDefaults = array(
    array("image" => $site['root']."template/img/home/bigbanner.png", "title" => "", "subtitle" => "", "ctaLabel" => "", "ctaLink" => ""),
    array("image" => $site['root']."template/img/home/bigbanner2.png", "title" => "", "subtitle" => "", "ctaLabel" => "", "ctaLink" => ""),
    array("image" => $site['root']."template/img/home/bigbanner3.png", "title" => "", "subtitle" => "", "ctaLabel" => "", "ctaLink" => "")
  );

  $homeRawSlider = strval($site['home_media']['slider_items'] ?? '');
  $homeDecodedSlider = json_decode($homeRawSlider, true);
  if(!is_array($homeDecodedSlider)) $homeDecodedSlider = array();

  $homeSliderItems = array();
  foreach($homeDecodedSlider as $item) {
    if(!is_array($item)) continue;
    $img = trim(strval($item["image"] ?? ""));
    if($img === "") continue;
    $homeSliderItems[] = array(
      "image" => $img,
      "title" => trim(strval($item["title"] ?? "")),
      "subtitle" => trim(strval($item["subtitle"] ?? "")),
      "ctaLabel" => trim(strval($item["ctaLabel"] ?? "")),
      "ctaLink" => trim(strval($item["ctaLink"] ?? ""))
    );
  }
  if(count($homeSliderItems) <= 0) $homeSliderItems = $homeSliderDefaults;

  $hm = $site['home_media'] ?? array();
  $homePick = function($value, $fallback) {
    $v = trim(strval($value ?? ""));
    return $v !== "" ? $v : $fallback;
  };

  $homeSlotsImage = $homePick($hm['slots_image'] ?? '', $site['root']."template/img/home/Slots.png");
  $homeSportsbookImage = $homePick($hm['sportsbook_image'] ?? '', $site['root']."template/img/home/Live.png");
  $homeCrashImage = $homePick($hm['casino_crash_image'] ?? '', $site['root']."template/img/home/Crash.png");
  $homeDiceImage = $homePick($hm['casino_dice_image'] ?? '', $site['root']."template/img/home/Dice.png");
  $homePlinkoImage = $homePick($hm['casino_plinko_image'] ?? '', $site['root']."template/img/home/Plinko.png");
  $homeTowerImage = $homePick($hm['casino_tower_image'] ?? '', $site['root']."template/img/home/Towers.png");
  $homeMinesImage = $homePick($hm['casino_mines_image'] ?? '', $site['root']."template/img/home/Mines.png");
  $homeRouletteImage = $homePick($hm['casino_roulette_image'] ?? '', $site['root']."template/img/home/Roulette.png");

?>

<script type="text/javascript">
  let si = null;
  let currentSlide = 0;
  let totalSlides = 0;
  let currentVisibleCount = 1;
  let totalPages = 0;

  const isDesktopSlider = () => window.matchMedia('(min-width: 1025px)').matches;
  const getVisibleCount = () => (isDesktopSlider() ? 2 : 1);

  const normalizeSlideIndex = () => {
    if (totalSlides <= 0) {
      currentSlide = 0;
      return;
    }
    const v = getVisibleCount();
    currentSlide = Math.floor(currentSlide / v) * v;
    if (currentSlide >= totalSlides) currentSlide = 0;
    if (currentSlide < 0) currentSlide = 0;
  };

  const buildSliderDots = () => {
    const dotsWrap = document.getElementById('home_slider_dots');
    const controls = document.querySelector('.slider-controls');
    if (!dotsWrap || !controls) return;

    const v = getVisibleCount();
    totalPages = Math.max(1, Math.ceil(totalSlides / v));
    currentVisibleCount = v;

    if (totalSlides <= v) {
      controls.style.display = 'none';
      dotsWrap.innerHTML = '';
      return;
    }

    controls.style.display = '';
    let html = '';
    for (let p = 0; p < totalPages; p++) {
      html += `<div data-slide-page="${p}" data-active="false"></div>`;
    }
    dotsWrap.innerHTML = html;
    dotsWrap.querySelectorAll('[data-slide-page]').forEach((dot) => {
      dot.addEventListener('click', () => {
        goToSlidePage(Number(dot.getAttribute('data-slide-page') || 0));
      });
    });
  };

  const applySlideState = () => {
    const slides = document.querySelectorAll('.slider2 img.s');
    const dots = document.querySelectorAll('#home_slider_dots [data-slide-page]');
    if (!slides.length) return;

    const v = getVisibleCount();
    const visibleMap = {};
    for (let i = 0; i < Math.min(v, totalSlides); i++) {
      visibleMap[(currentSlide + i) % totalSlides] = i;
    }

    slides.forEach((item, idx) => {
      if (visibleMap[idx] === undefined) {
        item.style.display = 'none';
        return;
      }
      const pos = visibleMap[idx];
      const width = (100 / v);
      item.style.display = 'block';
      item.style.width = width + '%';
      item.style.left = (pos * width) + '%';
      item.style.right = 'auto';
    });

    const activePage = Math.floor(currentSlide / v) % Math.max(1, totalPages);
    dots.forEach((dot, idx) => {
      dot.setAttribute('data-active', (idx === activePage) ? 'true' : 'false');
    });
  };

  function goToSlidePage(pageIndex) {
    if (totalSlides <= 0) return;
    const v = getVisibleCount();
    const p = Math.max(0, Math.min(Math.max(0, totalPages - 1), Number(pageIndex) || 0));
    currentSlide = p * v;
    applySlideState();
  }

  function nextSlide(step = 1) {
    if (totalSlides <= 0) return;
    const v = getVisibleCount();
    currentSlide += (Number(step) || 1) * v;
    if (currentSlide >= totalSlides) currentSlide = 0;
    if (currentSlide < 0) {
      const pages = Math.max(1, Math.ceil(totalSlides / v));
      currentSlide = (pages - 1) * v;
      if (currentSlide >= totalSlides) currentSlide = Math.max(0, totalSlides - v);
    }
    applySlideState();
  }

  const setupHomeSlider = () => {
    totalSlides = document.querySelectorAll('.slider2 img.s').length;
    if (totalSlides <= 0) return;

    normalizeSlideIndex();
    buildSliderDots();
    applySlideState();
    if (si) clearInterval(si);

    if (totalSlides > getVisibleCount()) {
      si = setInterval(() => nextSlide(1), 2 * 2000);
    } else {
      document.querySelectorAll('.slider2 .arrow').forEach((el) => { el.style.display = 'none'; });
      const controls = document.querySelector('.slider-controls');
      if (controls) controls.style.display = 'none';
    }

    if (totalSlides > getVisibleCount()) {
      document.querySelectorAll('.slider2 .arrow').forEach((el) => { el.style.display = ''; });
    }
  };

  document.addEventListener('DOMContentLoaded', () => {
    setupHomeSlider();
    window.addEventListener('resize', () => {
      const nextVisible = getVisibleCount();
      if (nextVisible !== currentVisibleCount) {
        setupHomeSlider();
      }
    });
  });
</script>

<div class="home">
  <div class="slider2">
    <?php foreach($homeSliderItems as $idx => $slide) { ?>
      <img
        class="s"
        data-active="<?php echo $idx === 0 ? 'true' : 'false'; ?>"
        src="<?php echo htmlspecialchars($slide['image'], ENT_QUOTES, 'UTF-8'); ?>"
        alt=""
        style="border-radius:0;<?php if($idx !== 0) echo 'display:none;'; ?>"
        onerror="this.onerror=null;this.src='<?php echo $site['root'];?>template/img/home/bigbanner.png';"
      />
    <?php } ?>

    <div class="arrow left" onclick="nextSlide(-1)"><i class="fa fa-chevron-left"></i></div>
    <div class="arrow right" onclick="nextSlide(1)"><i class="fa fa-chevron-right"></i></div>
  </div>

  <div class="slider-controls">
    <div id="home_slider_dots" style="display:inline-block;">
    </div>
  </div>

  <section class="home-top-games" id="home_top_games" style="display:none">
    <div class="home-top-games-head">
      <h2>Top Games</h2>
      <p>Hot slots selected from your admin panel.</p>
    </div>
    <div class="home-top-games-marquee" id="home_top_games_marquee">
      <div class="home-top-games-track" id="home_top_games_track"></div>
    </div>
  </section>

  <h2>Slots</h2>
  <p>Enjoy casino games at the comforts of your home!</p>
  <div class="grid2">
    <a href="/slots"><img src="<?php echo htmlspecialchars($homeSlotsImage, ENT_QUOTES, 'UTF-8'); ?>" onerror="this.onerror=null;this.src='<?php echo $site['root'];?>template/img/home/Slots.png';" alt="" /></a>
  </div>

  <h2>Sportsbook</h2>
  <p>Track live and pre-match odds from multiple bookmakers.</p>
  <div class="grid2">
    <a href="/sportsbook"><img src="<?php echo htmlspecialchars($homeSportsbookImage, ENT_QUOTES, 'UTF-8'); ?>" onerror="this.onerror=null;this.src='<?php echo $site['root'];?>template/img/home/Live.png';" alt="" /></a>
  </div>

  <h2>Casino</h2>
  <p>Play one of our classic games!</p>
  <div class="grid3">
    <a href="/crash"><img src="<?php echo htmlspecialchars($homeCrashImage, ENT_QUOTES, 'UTF-8'); ?>" onerror="this.onerror=null;this.src='<?php echo $site['root'];?>template/img/home/Crash.png';" alt="" /></a>
    <a href="/dice"><img src="<?php echo htmlspecialchars($homeDiceImage, ENT_QUOTES, 'UTF-8'); ?>" onerror="this.onerror=null;this.src='<?php echo $site['root'];?>template/img/home/Dice.png';" alt="" /></a>
    <a href="/plinko"><img src="<?php echo htmlspecialchars($homePlinkoImage, ENT_QUOTES, 'UTF-8'); ?>" onerror="this.onerror=null;this.src='<?php echo $site['root'];?>template/img/home/Plinko.png';" alt="" /></a>
    <a href="/tower"><img src="<?php echo htmlspecialchars($homeTowerImage, ENT_QUOTES, 'UTF-8'); ?>" onerror="this.onerror=null;this.src='<?php echo $site['root'];?>template/img/home/Towers.png';" alt="" /></a>
    <a href="/minesweeper"><img src="<?php echo htmlspecialchars($homeMinesImage, ENT_QUOTES, 'UTF-8'); ?>" onerror="this.onerror=null;this.src='<?php echo $site['root'];?>template/img/home/Mines.png';" alt="" /></a>
    <a href="/roulette"><img src="<?php echo htmlspecialchars($homeRouletteImage, ENT_QUOTES, 'UTF-8'); ?>" onerror="this.onerror=null;this.src='<?php echo $site['root'];?>template/img/home/Roulette.png';" alt="" /></a>

  </div>

  <h2>Live winnings</h2>
  <div style="width:100%;height:3px;float:left;background:linear-gradient( 90deg, #33c16c 0%, #277d51 49.26%, rgba(11, 104, 192, 0) 100%, #33c16c 100%);margin:3px 0 10px"></div>

  <div class="table-container dice-table responsive" style="width:100%;">
      <div class="table-header">
        <div class="table-row">
          <div class="table-column text-left">Game</div>
          <div class="table-column text-left">Player</div>
          <div class="table-column text-left">Wager</div>
          <div class="table-column text-left">Multi</div>
          <div class="table-column text-left">Payout</div>
        </div>
      </div>

      <div class="table-body" id="live_history"></div>
    </div>
</div>

<style>
  .home .slider2 {
    aspect-ratio: 16 / 3.15;
    min-height: 128px;
  }

  .home .slider2 img.s {
    height: 100%;
    object-fit: cover;
    object-position: center;
  }

  .home .slider2 .arrow {
    width: 90px;
  }

  @media (max-width: 1024px) {
    .home .slider2 {
      aspect-ratio: 16 / 6.8;
      min-height: 130px;
    }
  }

  .home-top-games {
    width: 100%;
    float: left;
    margin: 6px 0 18px;
  }

  .home-top-games-head h2 {
    margin: 0;
    text-align: left;
  }

  .home-top-games-head p {
    margin: 2px 0 10px;
    text-align: left;
    color: #8fa6c2;
  }

  .home-top-games-marquee {
    width: 100%;
    float: left;
    overflow: hidden;
    border-radius: 10px;
    border: 1px solid #2a3a52;
    background: linear-gradient(90deg, rgba(17,25,35,.9) 0%, rgba(27,38,55,.9) 100%);
    padding: 10px 0;
    position: relative;
  }

  .home-top-games-marquee:before,
  .home-top-games-marquee:after {
    content: '';
    position: absolute;
    top: 0;
    bottom: 0;
    width: 26px;
    pointer-events: none;
    z-index: 3;
  }

  .home-top-games-marquee:before {
    left: 0;
    background: linear-gradient(90deg, rgba(17,25,35,.95) 0%, rgba(17,25,35,0) 100%);
  }

  .home-top-games-marquee:after {
    right: 0;
    background: linear-gradient(270deg, rgba(17,25,35,.95) 0%, rgba(17,25,35,0) 100%);
  }

  .home-top-games-track {
    display: flex;
    align-items: stretch;
    gap: 8px;
    width: max-content;
    padding: 0 8px;
    will-change: transform;
    animation: homeTopGamesMove 50s linear infinite;
  }

  .home-top-games-marquee:hover .home-top-games-track {
    animation-play-state: paused;
  }

  @keyframes homeTopGamesMove {
    from { transform: translateX(-50%); }
    to { transform: translateX(0); }
  }

  .home-top-game-card {
    width: var(--top-game-card-width, 150px);
    min-width: var(--top-game-card-width, 150px);
    background: #1b2433;
    border: 1px solid #33455f;
    border-radius: 8px;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    text-decoration: none !important;
  }

  .home-top-game-thumb {
    width: 100%;
    aspect-ratio: 1.35 / 1;
    object-fit: cover;
    display: block;
    background: #141a25;
  }

  .home-top-game-meta {
    padding: 7px 7px 8px;
  }

  .home-top-game-title {
    font-size: 12px;
    font-weight: 700;
    color: #ffffff;
    line-height: 1.25;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }

  .home-top-game-provider {
    font-size: 10px;
    color: #3bc117;
    margin-top: 3px;
    opacity: .9;
    text-transform: uppercase;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }

  @media (max-width: 768px) {
    .home-top-games {
      margin: 4px 0 14px;
    }

    .home-top-games-head p {
      margin-bottom: 8px;
      font-size: 13px;
    }

    .home-top-games-marquee {
      padding: 8px 0;
      border-radius: 8px;
    }
  }
</style>

<script>
  (function() {
    const section = document.getElementById('home_top_games');
    const marquee = document.getElementById('home_top_games_marquee');
    const track = document.getElementById('home_top_games_track');
    if (!section || !marquee || !track) return;

    const fallbackThumb = '<?php echo $site['root'];?>template/img/home/Slots.png';

    const esc = (v) => String(v == null ? '' : v)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#039;');

    const cardWidth = () => {
      const w = marquee.clientWidth || 360;
      const value = Math.floor((w - (8 * 5)) / 4);
      return Math.max(82, Math.min(220, value));
    };

    const gameCard = (g) => {
      const id = encodeURIComponent(String(g.identifier2 || ''));
      const title = esc(g.title || 'Slot Game');
      const provider = esc(g.provider || 'Provider');
      const image = esc(g.image || fallbackThumb);
      return `
        <a class="home-top-game-card" href="/slots_game/${id}" title="${title}">
          <img class="home-top-game-thumb" src="${fallbackThumb}" data-src="${image}" alt="${title}" />
          <div class="home-top-game-meta">
            <div class="home-top-game-title">${title}</div>
            <div class="home-top-game-provider">${provider}</div>
          </div>
        </a>
      `;
    };

    const hydrateImages = () => {
      const imgs = track.querySelectorAll('img[data-src]');
      imgs.forEach((img) => {
        if (img.dataset.loaded === '1') return;
        const remote = img.getAttribute('data-src');
        if (!remote) return;
        const probe = new Image();
        probe.onload = () => { img.src = remote; img.dataset.loaded = '1'; };
        probe.onerror = () => { img.dataset.loaded = '1'; };
        probe.src = remote;
      });
    };

    const render = (games) => {
      if (!Array.isArray(games) || games.length === 0) {
        section.style.display = 'none';
        return;
      }

      const width = cardWidth();
      marquee.style.setProperty('--top-game-card-width', width + 'px');

      const cards = games.map(gameCard).join('');
      // Duplicate to create smooth infinite marquee
      track.innerHTML = cards + cards + cards;
      section.style.display = 'block';
      hydrateImages();
    };

    const load = async () => {
      try {
        const r = await fetch('/api/homeTopGames', { credentials: 'same-origin' });
        const j = await r.json();
        if (!j || j.status !== 'ok') throw new Error('Failed');
        render(j.games || []);
      } catch (e) {
        section.style.display = 'none';
      }
    };

    window.addEventListener('resize', () => {
      const width = cardWidth();
      marquee.style.setProperty('--top-game-card-width', width + 'px');
    });

    load();
  })();
</script>
