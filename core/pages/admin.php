<link rel="stylesheet" type="text/css" href="/template/css/admin.css?v=20260425-2" />
<?php echo '<script> const USERID = "'.$user['userid'].'";</script>'; ?>
<?php error_reporting(0); ?>
<script>
  if (document.body) {
    document.body.classList.add('admin-mode');
  } else {
    document.addEventListener('DOMContentLoaded', function(){ document.body.classList.add('admin-mode'); });
  }
</script>
<style>
  /* Force high-priority admin layout + visibility (avoids theme overrides) */
  body.admin-mode #page_loader.main-panel {
    left: 0 !important;
    right: 0 !important;
    padding: 16px 20px 22px 20px !important;
    overflow-y: auto !important;
    overflow-x: hidden !important;
  }

  body.admin-mode .pullout[data-pullout="menu"],
  body.admin-mode .pullout_view[data-pullout="menu"],
  body.admin-mode .pullout[data-pullout="chat"],
  body.admin-mode .pullout_view[data-pullout="chat"] {
    display: none !important;
  }

  .admin .admin-workspace {
    display: grid !important;
    grid-template-columns: 272px minmax(0, 1fr) !important;
    gap: 18px !important;
    align-items: start !important;
    width: 100% !important;
  }

  .admin .admin-side {
    display: flex !important;
    flex-direction: column !important;
    position: sticky !important;
    left: auto !important;
    top: 92px !important;
    bottom: auto !important;
    width: 280px !important;
    min-width: 280px !important;
    background: #151c28 !important;
    border: 1px solid #2b3445 !important;
    border-radius: 10px !important;
    padding: 14px !important;
    max-height: calc(100vh - 110px) !important;
    overflow: auto !important;
    z-index: 45 !important;
  }

  .admin .admin-side-link {
    display: flex !important;
    width: 100% !important;
    align-items: center !important;
    gap: 8px !important;
    margin: 0 0 8px 0 !important;
    padding: 10px 12px !important;
    background: #1c2433 !important;
    color: #f3f6fb !important;
    border: 1px solid #3a455f !important;
    border-radius: 6px !important;
    text-align: left !important;
    font-weight: 600 !important;
    float: none !important;
    clear: both !important;
    cursor: pointer !important;
    opacity: 1 !important;
    font-size: 18px !important;
    line-height: 1.2 !important;
  }

  .admin .admin-side-link:hover {
    background: #243047 !important;
    color: #ffffff !important;
  }

  .admin .admin-side-link.is-active {
    background: #3BC117 !important;
    border-color: #3BC117 !important;
    color: #ffffff !important;
  }

  .admin .admin-content {
    margin-left: 0 !important;
    padding: 0 !important;
    width: 100% !important;
    max-width: 100% !important;
  }

  .admin input,
  .admin textarea,
  .admin select {
    color: #111111 !important;
    -webkit-text-fill-color: #111111 !important;
  }

  .admin .admin-content input[type="text"],
  .admin .admin-content input[type="number"],
  .admin .admin-content input[type="email"],
  .admin .admin-content textarea,
  .admin .admin-content select {
    background: #ffffff !important;
    color: #111111 !important;
    -webkit-text-fill-color: #111111 !important;
    border: 1px solid #cfd6df !important;
    opacity: 1 !important;
  }

  .admin .admin-content input::placeholder,
  .admin .admin-content textarea::placeholder {
    color: #6b7280 !important;
    -webkit-text-fill-color: #6b7280 !important;
    opacity: 1 !important;
  }

  .admin .admin-content select option {
    color: #111111 !important;
    background: #ffffff !important;
  }

  /* Keep media previews undistorted in White Label panel */
  .admin img[id^="wl_home_section_"][id$="_preview"],
  .admin img[id^="wl_slider_image_preview_"] {
    width: 100% !important;
    height: 92px !important;
    max-height: none !important;
    object-fit: contain !important;
    object-position: center !important;
    background: #0f1623 !important;
  }

  @media (min-width: 1025px) {
    body.admin-mode #page_loader.main-panel {
      padding: 16px 20px 22px 20px !important;
      max-width: none !important;
      overflow-y: auto !important;
      overflow-x: hidden !important;
    }

    .admin {
      width: 100% !important;
      float: left !important;
    }

    .admin .admin-workspace {
      width: 100% !important;
      display: grid !important;
      grid-template-columns: 272px minmax(0, 1fr) !important;
      gap: 18px !important;
      align-items: start !important;
    }

    .admin .admin-side {
      position: sticky !important;
      left: auto !important;
      top: 90px !important;
      bottom: auto !important;
      width: 272px !important;
      min-width: 272px !important;
      padding: 14px !important;
      border-radius: 10px !important;
      border-color: #33415a !important;
      box-shadow: 0 10px 30px rgba(4, 8, 14, .45) !important;
      max-height: calc(100vh - 108px) !important;
      overflow: auto !important;
    }

    .admin .admin-side-title {
      font-size: 12px !important;
      letter-spacing: 1px !important;
      color: #9caec9 !important;
      margin-bottom: 10px !important;
    }

    .admin .admin-side-link {
      min-height: 42px !important;
      font-size: 14px !important;
      border-radius: 8px !important;
      margin-bottom: 9px !important;
      padding: 10px 12px !important;
    }

    .admin .admin-content {
      margin-left: 0 !important;
      padding: 0 0 20px 0 !important;
      width: 100% !important;
      max-width: none !important;
      min-width: 0 !important;
    }

    .admin .admin-content h3 {
      margin: 0 0 12px !important;
      padding: 10px 12px !important;
      border-radius: 10px !important;
      border: 1px solid rgba(79, 95, 122, .35) !important;
      background: linear-gradient(180deg, rgba(28, 35, 49, .95) 0%, rgba(23, 30, 43, .95) 100%) !important;
    }

    .admin .admin-content h3 span {
      font-weight: 700 !important;
      font-size: 22px !important;
      line-height: 1.15 !important;
      color: #f5f8ff !important;
    }

    .admin .admin-content .stats-container {
      width: 100% !important;
      gap: 14px !important;
    }

    .admin .stats-container[data-admin-panel="general"] {
      grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
    }

    .admin #admin-section-statistiques.stats-container {
      grid-template-columns: repeat(4, minmax(0, 1fr)) !important;
    }

    .admin .statss {
      border: 1px solid rgba(72, 88, 114, .32) !important;
      border-radius: 10px !important;
      box-shadow: 0 8px 20px rgba(6, 11, 18, .28) !important;
    }

    .admin [data-admin-panel="general"].stats-container .statss,
    .admin [data-admin-panel="statistiques"].stats-container .statss {
      padding: 16px 20px !important;
      min-height: 240px !important;
    }

    .admin #admin-section-credits.statss,
    .admin [data-admin-panel="whitelabel"].statss {
      margin-top: 12px !important;
      padding: 16px !important;
      min-height: auto !important;
      width: 100% !important;
      float: left !important;
      overflow: visible !important;
    }

    .admin .h-grid-4,
    .admin .h-grid-3,
    .admin .h-grid-2,
    .admin .wl-top-grid,
    .admin .wl-bottom-grid,
    .admin .wl-home-media-columns {
      width: 100% !important;
      gap: 14px !important;
    }

    .admin .h-grid-4 { grid-template-columns: repeat(4, minmax(0, 1fr)) !important; }
    .admin .h-grid-3 { grid-template-columns: repeat(3, minmax(0, 1fr)) !important; }
    .admin .h-grid-2,
    .admin .wl-bottom-grid { grid-template-columns: repeat(2, minmax(0, 1fr)) !important; }
    .admin .wl-home-media-columns { grid-template-columns: minmax(0, 1.25fr) minmax(0, 1fr) !important; }

    .admin [data-admin-panel="credits"] .h-grid-4 > div,
    .admin [data-admin-panel="credits"] .h-grid-3 > div,
    .admin [data-admin-panel="credits"] .h-grid-2 > div,
    .admin [data-admin-panel="whitelabel"] .wl-top-grid > div,
    .admin [data-admin-panel="whitelabel"] .wl-bottom-grid > div,
    .admin [data-admin-panel="whitelabel"] .wl-home-media-wrap,
    .admin [data-admin-panel="whitelabel"] .wl-home-media-columns > div {
      background: #161e2b !important;
      border: 1px solid rgba(72, 88, 114, .34) !important;
      border-radius: 10px !important;
      padding: 14px !important;
      box-shadow: 0 6px 16px rgba(8, 12, 20, .22) !important;
    }

    .admin [data-admin-panel="whitelabel"] #wl_games_list,
    .admin [data-admin-panel="whitelabel"] #wl_providers_list,
    .admin [data-admin-panel="credits"] #h_tree,
    .admin [data-admin-panel="credits"] #h_ledger {
      border: 1px solid rgba(76, 90, 114, .3) !important;
      border-radius: 8px !important;
      background: rgba(12, 17, 27, .55) !important;
      padding: 10px !important;
    }

    .admin .table-container.admin-table {
      width: 100% !important;
      margin-top: 10px !important;
      border: 1px solid rgba(74, 89, 113, .35) !important;
      border-radius: 10px !important;
      overflow: hidden !important;
      background: #141b27 !important;
      box-shadow: 0 8px 18px rgba(7, 11, 18, .22) !important;
    }

    .admin .more[data-admin-panel="utilisateurs"] {
      width: 100% !important;
      float: left !important;
      margin-top: 12px !important;
    }

    .admin .table-container.admin-table .table-header {
      background: rgba(26, 35, 50, .96) !important;
    }

    .admin .table-container.admin-table .table-body .table-row {
      border-top: 1px solid rgba(73, 88, 113, .2) !important;
    }

    .admin #admin-section-users .sort {
      display: inline-flex !important;
      align-items: center !important;
      gap: 10px !important;
    }
  }

  @media (max-width: 1024px) {
    body.admin-mode #page_loader.main-panel {
      padding: 16px !important;
    }
    .admin .admin-workspace {
      display: block !important;
    }
    .admin .admin-side {
      position: relative !important;
      left: auto !important;
      top: auto !important;
      bottom: auto !important;
      width: 100% !important;
      min-width: 0 !important;
      border-radius: 8px !important;
    }
    .admin .admin-content { margin-left: 0 !important; padding-left: 0 !important; }
  }

  @media (max-width: 768px) {
    body.admin-mode #page_loader.main-panel {
      padding: 12px !important;
    }

    .admin .admin-workspace {
      gap: 10px !important;
    }

    .admin .admin-side {
      position: sticky !important;
      top: 58px !important;
      display: block !important;
      white-space: nowrap !important;
      overflow-x: auto !important;
      overflow-y: hidden !important;
      padding: 8px !important;
      border-radius: 10px !important;
      border-left: 1px solid #2b3445 !important;
      z-index: 50 !important;
    }

    .admin .admin-side-title {
      display: none !important;
    }

    .admin .admin-side-link {
      display: inline-flex !important;
      width: auto !important;
      min-width: max-content !important;
      margin: 0 8px 0 0 !important;
      padding: 9px 12px !important;
      border-radius: 999px !important;
      font-size: 13px !important;
      line-height: 1 !important;
    }

    .admin .admin-content {
      margin-left: 0 !important;
      padding: 0 !important;
    }

    .admin h3 {
      margin: 0 0 12px !important;
    }

    .admin h3 span {
      width: 100% !important;
      margin-bottom: 8px !important;
    }

    .admin h3 input {
      width: 100% !important;
      margin-left: 0 !important;
      margin-bottom: 8px !important;
    }

    .admin h3 .sort {
      width: 100% !important;
      float: left !important;
      margin-top: 4px !important;
      display: flex !important;
      flex-wrap: wrap !important;
      gap: 8px !important;
    }

    .admin h3 .sort p,
    .admin h3 .sort span {
      margin: 0 !important;
      height: auto !important;
      line-height: 1.3 !important;
    }

    .admin .stats-container {
      grid-template-columns: 1fr !important;
      gap: 12px !important;
    }

    .admin [data-admin-panel="general"].stats-container {
      grid-template-columns: 1fr !important;
    }

    .admin #h_stats_cards,
    .admin .h-grid-4,
    .admin .h-grid-3,
    .admin .h-grid-2 {
      grid-template-columns: 1fr !important;
      gap: 10px !important;
    }

    .admin [data-admin-panel="credits"] > div {
      margin-top: 10px !important;
    }

    .admin .statss {
      padding: 12px !important;
    }

    .admin .statss h5 {
      font-size: 11px !important;
      letter-spacing: .6px !important;
    }

    .admin .admin-content input[type="text"],
    .admin .admin-content input[type="number"],
    .admin .admin-content input[type="email"],
    .admin .admin-content textarea,
    .admin .admin-content select {
      width: 100% !important;
      min-height: 42px !important;
      font-size: 15px !important;
    }

    .admin .admin-content button.site-button {
      width: 100% !important;
      min-height: 42px !important;
      font-size: 14px !important;
      font-weight: 700 !important;
    }

    .admin .table-container {
      overflow-x: auto !important;
      -webkit-overflow-scrolling: touch !important;
    }

    .admin .table-header,
    .admin .table-body {
      min-width: 860px !important;
    }

    .admin .more {
      width: 100% !important;
      min-height: 42px !important;
    }
  }
</style>
<script type="text/javascript">
  let amount = 10;
  let search = '';

  const loadMore = () => {
    amount += 10;
    drawUsers();
  }

  const searchUsers = val => {
    amount = 10;
    search = val;
    drawUsers();
  }

  const genTrx = (name, amount) => {
    return `
      <div class="tr">
        <div>${name}</div>
        <span>${parseFloat(amount).toFixed(2)}</span>
      </div>
    `;
  }

  const expandUser = id => {
    const el = $(`.infoo[data-expanduser="${id}"]`);
    const el2 = $(`.arroww[data-expanduser="${id}"]`);

    if(el.attr('data-show') == 'false') {
      el.attr('data-show', 'true');
      el2.attr('data-show', 'true');
    } else {
      el.attr('data-show', 'false');
      el2.attr('data-show', 'false');
    }
  }

  let currentSortUsers = 0;

  const sortUsers = type => {
    if(currentSortUsers == type) return console.log('failed');

    $('.sortt').attr('data-active', 'false');
    $(`#sort_users_${type}`).attr('data-active', 'true');

    currentSortUsers = type;

    drawUsers();
  }

  const drawUsers = () => {
    let el = document.getElementById('users_table');
    let html = '';
    el.innerHTML = '';

    search = search.toLowerCase();

    let sUsers = JSON.parse(JSON.stringify(users));
    sUsers = sUsers.filter(x => x.name.toLowerCase().includes(search) || x.username.toLowerCase().includes(search) || x.userid.toLowerCase().includes(search));

    document.getElementById('load_more').setAttribute('data-disabled', sUsers.length < amount);

    for(let i in sUsers) {
      const _trx = trx.filter(x => x.userid == sUsers[i].userid);

      sUsers[i].withdraw_total = 0;
      sUsers[i].deposit_total = 0;

      for(let j in _trx) {
        let __bet = _trx[j].service.split('_');

        if(__bet[1] == 'deposit') {
          sUsers[i].deposit_total += parseFloat(Math.abs(_trx[j].amount));
        } else if(__bet[1] == 'withdraw') {
          sUsers[i].withdraw_total += parseFloat(Math.abs(_trx[j].amount));
        }
      }
    }




    if(currentSortUsers == 0) {
      sUsers.sort((a,b) => (parseFloat(b.balance) > parseFloat(a.balance)) ? 1 : ((parseFloat(a.balance) > parseFloat(b.balance)) ? -1 : 0));
    } else if(currentSortUsers == 1) {
      sUsers.sort((a,b) => (parseFloat(b.deposit_total) > parseFloat(a.deposit_total)) ? 1 : ((parseFloat(a.deposit_total) > parseFloat(b.deposit_total)) ? -1 : 0));
    } else if(currentSortUsers == 2) {
      sUsers.sort((a,b) => (parseFloat(b.withdraw_total) > parseFloat(a.withdraw_total)) ? 1 : ((parseFloat(a.withdraw_total) > parseFloat(b.withdraw_total)) ? -1 : 0));
    }


    
    if(sUsers.length > amount) sUsers.length = amount;



    for(let i=0; i<amount - 1; i++) {
      if(!sUsers[i]) break;
      const user = sUsers[i];
      const date = new Date(user.time_create * 1000);
      const dateArray = [
        date.getDate(),
        date.getMonth(),
        date.getFullYear(),

        date.getHours(),
        date.getMinutes()
      ];

      for(let j in dateArray) {
        if(dateArray[j] <= 9) dateArray[j] = `0${dateArray[j]}`;
      }

      const _bets = bets.filter(x => x.userid == user.userid);
      const _trx = trx.filter(x => x.userid == user.userid);

      var html_deposit = '';
      var html_withdraw = '';
      var html_home = '';
      var html_slots = '';

      for(let j in _bets) {
        let __bet = _bets[j].service.split('_');

        if(__bet[0] == 'slots') {
          html_slots += genTrx(_bets[j].service, _bets[j].amount);
        } else {
          html_home += genTrx(_bets[j].service, _bets[j].amount);
        }
      }

      for(let j in _trx) {
        let __bet = _trx[j].service.split('_');

        if(__bet[1] == 'deposit') {
          html_deposit += genTrx(_trx[j].service, _trx[j].amount);
        } else {
          html_withdraw += genTrx(_trx[j].service, _trx[j].amount);
        }
      }

      html += `
        <div class="table-row">
          <div class="table-column text-left">
            <div class="flex items-center height-full gap-1">
              <img class="icon-small rounded-full" src="${user.avatar}">
              <div class="txt">
                <p>${user.name}</p>
                <span>${user.userid}</span>
              </div>
            </div>
          </div>

          <div class="table-column text-left winn">
            <div data-val="${user.classic_profit}" style="color:${user.classic_profit >= 0 ? 'var(--roulette-green)' : 'var(--roulette-red)'}">${parseFloat(user.classic_profit).toFixed(2)}<i class="fa fa-coins"></i></div>
            <p>${parseFloat(user.classic_wager).toFixed(2)}</p>
          </div>

          <div class="table-column text-left winn">
            <div data-val="${user.slots_profit}" style="color:${user.slots_profit >= 0 ? 'var(--roulette-green)' : 'var(--roulette-red)'}">${parseFloat(user.slots_profit).toFixed(2)}<i class="fa fa-coins"></i></div>
            <p>${parseFloat(user.slots_wager).toFixed(2)}</p>
          </div>

          <div class="table-column text-left winn">
            <div>${parseFloat(user.balance).toFixed(2)}<i class="fa fa-coins"></i></div>
          </div>

          <div class="table-column text-left winn">
            <div>${parseFloat(user.deposit_total).toFixed(2)}<i class="fa fa-coins"></i></div>
          </div>

          <div class="table-column text-left winn">
            <div>${parseFloat(user.withdraw_total).toFixed(2)}<i class="fa fa-coins"></i></div>
          </div>

          <div class="table-column text-left winn">
            <div>${dateArray[0]}-${dateArray[1]}-${dateArray[2]}</div>
            <p>${dateArray[3]}:${dateArray[4]}</p>
          </div>

          <div class="table-column text-left winn" style="font-size:16px;" onclick="expandUser('${user.userid}')">
            <i class="fa fa-chevron-down moree arroww" style="color:#8f9bad" data-expanduser="${user.userid}" data-show="false"></i>
          </div>
        </div>
        `;

      // if(i == 0) {
        html += `
          <div class="table-row infoo" data-expanduser="${user.userid}" data-show="false" style="position:relative">
            <div class="table-column text-left winn">
              <p style="font-size:14px;color:#8f9bad;width:100%;float:left">IP Address:</p>
              <p style="width:100%;float:left;color:#fff">${user.ip || '-'}</p>

              <p style="font-size:14px;color:#8f9bad;width:100%;float:left;margin-top:15px">Email:</p>
              <p style="width:100%;float:left;color:#fff">${user.email || '-'}</p>
            </div>

              <div class="table-column text-left winn">
                <p>Deposit transactions</p>

                <div class="trc">${html_deposit}</div>
              </div>

              <div class="table-column text-left winn">
                <p>Withdraw transactions</p>

                <div class="trc">${html_withdraw}</div>
              </div>

              <div class="table-column text-left winn">
                <p>Home games transactions</p>

                <div class="trc">${html_home}</div>
              </div>

              <div class="table-column text-left winn">
                <p>Slots transactions</p>

                <div class="trc">${html_slots}</div>
              </div>
            </div>
        `;
      // }
    }

    el.innerHTML = html;
  }

  const drawDeposits = () => {
    let el = document.getElementById('users_table');
    let html = '';

    let trx2 = JSON.parse(JSON.stringify(trx));
    trx2 = trx2.filter(x => x.service.split('_')[1] == 'deposit');
    trx2.sort((a,b) => (parseFloat(b.time) > parseFloat(a.time)) ? 1 : ((parseFloat(a.time) > parseFloat(b.time)) ? -1 : 0));

    if(trx2.length > 10) trx2.length = 10;

    for(let i in trx2) {
      const user = trx2[i];
      const user2 = users.filter(x => x.userid == user.userid)[0] || {name: '[unknown]', avatar: 'http://casino-site.test:8080/template/img/avatar1.png'};

      console.log(user.time);

      const date = new Date(parseInt(user.time) * 1000);
      console.log(date);
      const dateArray = [
        date.getDate(),
        date.getMonth(),
        date.getFullYear(),

        date.getHours(),
        date.getMinutes()
      ];

      for(let j in dateArray) {
        if(dateArray[j] <= 9) dateArray[j] = `0${dateArray[j]}`;
      }

      html += `
        <div class="table-row">
          <div class="table-column text-left">
            <div class="flex items-center height-full gap-1">
              <img class="icon-small rounded-full" src="${user2.avatar}">
              <div class="txt">
                <p>${user2.name}</p>
                <span>${user.userid}</span>
              </div>
            </div>
          </div>

          <div class="table-column text-left winn">
            <div>${parseFloat(user.amount).toFixed(2)}<i class="fa fa-coins"></i></div>
          </div>

          <div class="table-column text-left winn">
            <p>${user.service}</p>
          </div>

          <div class="table-column text-left winn">
            <div>${dateArray[0]}-${dateArray[1]}-${dateArray[2]}</div>
            <p>${dateArray[3]}:${dateArray[4]}</p>
          </div>
        </div>
      `;
    }

    $('#deposits_table').html(html);
  }

  $(document).ready(() => {
    drawUsers();
    drawDeposits();
  });
</script>
<?php echo '<script>const users = '.json_encode($users).';</script>'; ?>
<?php echo '<script>const bets = '.json_encode($bets).';</script>'; ?>
<?php echo '<script>const trx = '.json_encode($trx).';</script>'; ?>
<script type="text/javascript">
  for(let i in users) {
    let bts = bets.filter(x => x.userid == users[i].userid);

    let slots_profit = 0;
    let slots_wager = 0;
    let classic_profit = 0;
    let classic_wager = 0;

    for(let j in bts) {
      const bet = bts[j];

      if(bet) {
        const service = bet.service.split('_');

        bet.amount = parseFloat(bet.amount);

        if(service[0] == 'slots') {
          if(service[1] == 'bet') slots_wager += Math.abs(bet.amount);
          slots_profit += bet.amount;
        } else {
          if(service[1] == 'bet') classic_wager += Math.abs(bet.amount);
          classic_profit += bet.amount;
        }
      }
    }

    users[i].slots_profit = slots_profit;
    users[i].slots_wager = slots_wager;
    users[i].classic_profit = classic_profit;
    users[i].classic_wager = classic_wager;
  }
</script>


<div class="admin">
  <style>
    .pullout[data-pullout="menu"], .pullout_view[data-pullout="menu"] { display:none !important; }
  </style>

  <div class="admin-workspace">
    <aside class="admin-side">
      <div class="admin-side-title">Configuration</div>
      <button type="button" class="admin-side-link is-active" data-admin-tab="general"><i class="fa fa-sliders"></i> General</button>
      <button type="button" class="admin-side-link" data-admin-tab="credits"><i class="fa fa-coins"></i> Credits</button>
      <button type="button" class="admin-side-link" data-admin-tab="statistiques"><i class="fa fa-chart-line"></i> Statistiques</button>
      <button type="button" class="admin-side-link" data-admin-tab="whitelabel"><i class="fa fa-paint-brush"></i> White Label</button>
      <button type="button" class="admin-side-link" data-admin-tab="utilisateurs"><i class="fa fa-users"></i> Utilisateurs</button>
      <button type="button" class="admin-side-link" data-admin-tab="retraits"><i class="fa fa-credit-card"></i> Retraits</button>
    </aside>

    <div class="admin-content">

  <h3 id="admin-section-top">
    <span>Admin Control Center</span>
  </h3>

  <?php
    $AdminConfig = new Config();
    $AdminSettings = $AdminConfig->settings();
  ?>

  <h3 id="admin-section-general" data-admin-panel="general" style="margin-top:30px">
    <span>Admin Controls</span>
  </h3>

  <div class="stats-container" data-admin-panel="general" style="grid-template-columns: 1fr 1fr;">
    <div class="statss" style="min-height:auto">
      <h5>Site settings</h5>
      <div style="display:flex;flex-direction:column;gap:10px;margin-top:10px">
        <input id="adm_site_name" type="text" placeholder="Site name" value="<?php echo htmlspecialchars($AdminSettings['name'] ?? '', ENT_QUOTES); ?>" />
        <input id="adm_site_url" type="text" placeholder="Site url" value="<?php echo htmlspecialchars($AdminSettings['url'] ?? '', ENT_QUOTES); ?>" />
        <input id="adm_site_port" type="number" placeholder="Socket port" value="<?php echo htmlspecialchars($AdminSettings['port'] ?? '', ENT_QUOTES); ?>" />
        <select id="adm_maintenance">
          <option value="0" <?php echo (intval($AdminSettings['maintenance'] ?? 0) === 0) ? 'selected' : ''; ?>>Maintenance OFF</option>
          <option value="1" <?php echo (intval($AdminSettings['maintenance'] ?? 0) === 1) ? 'selected' : ''; ?>>Maintenance ON</option>
        </select>
        <textarea id="adm_maintenance_message" placeholder="Maintenance message" style="min-height:80px"><?php echo htmlspecialchars($AdminSettings['maintenance_message'] ?? '', ENT_QUOTES); ?></textarea>
        <button class="site-button black" onclick="adminSaveSiteSettings(event)">Save settings</button>
      </div>
    </div>

    <div class="statss" style="min-height:auto">
      <h5>User management</h5>
      <div style="display:flex;flex-direction:column;gap:10px;margin-top:10px">
        <input id="adm_userid" type="number" placeholder="User ID (userid)" />
        <input id="adm_user_balance" type="text" placeholder="Balance (e.g. 100.00)" />
        <input id="adm_user_rank" type="number" placeholder="Rank (0=Member, 1=Admin, 100=Owner)" />
        <button class="site-button black" onclick="adminUpdateUser(event)">Update user</button>
        <div style="font-size:12px;opacity:0.75">Tip: to promote yourself, set your userid to rank 100.</div>
      </div>
    </div>
  </div>

  <div class="statss" id="admin-section-credits" data-admin-panel="credits" style="min-height:auto;margin-top:20px;padding-right:20px">
    <h5>Hierarchy Control Center</h5>
    <div class="h-grid-4" style="display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:12px;margin-top:12px" id="h_stats_cards">
      <div style="background:var(--site-color-bg-body);padding:10px;border-radius:6px">
        <div style="font-size:12px;opacity:.7">Volume today</div>
        <div id="h_stat_volume" style="font-size:20px;font-weight:600">0.00</div>
      </div>
      <div style="background:var(--site-color-bg-body);padding:10px;border-radius:6px">
        <div style="font-size:12px;opacity:.7">Agents</div>
        <div id="h_stat_agents" style="font-size:20px;font-weight:600">0</div>
      </div>
      <div style="background:var(--site-color-bg-body);padding:10px;border-radius:6px">
        <div style="font-size:12px;opacity:.7">Players</div>
        <div id="h_stat_players" style="font-size:20px;font-weight:600">0</div>
      </div>
      <div style="background:var(--site-color-bg-body);padding:10px;border-radius:6px">
        <div style="font-size:12px;opacity:.7">My user id</div>
        <div id="h_stat_me" style="font-size:20px;font-weight:600">-</div>
      </div>
    </div>

    <div class="h-grid-3" style="display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:12px;margin-top:14px">
      <div style="background:var(--site-color-bg-body);padding:10px;border-radius:6px">
        <div style="font-weight:600;margin-bottom:8px">Create account</div>
        <div style="display:flex;flex-direction:column;gap:8px">
          <select id="h_new_type">
            <option value="agent">Agent</option>
            <option value="player" selected>Player</option>
          </select>
          <input id="h_new_username" type="text" placeholder="username" />
          <input id="h_new_email" type="email" placeholder="email" />
          <input id="h_new_name" type="text" placeholder="name" />
          <input id="h_new_password" type="text" placeholder="password (ex: Admin#2026!)" />
          <button class="site-button black" onclick="hCreateAccount(event)">Create</button>
        </div>
      </div>

      <div style="background:var(--site-color-bg-body);padding:10px;border-radius:6px">
        <div style="font-weight:600;margin-bottom:8px">Mint credits (admin)</div>
        <div style="display:flex;flex-direction:column;gap:8px">
          <input id="h_mint_to" type="number" placeholder="to_userid" />
          <input id="h_mint_amount" type="number" step="0.00000001" placeholder="amount" />
          <input id="h_mint_note" type="text" placeholder="note (optional)" />
          <button class="site-button black" onclick="hMintCredits(event)">Mint</button>
        </div>
      </div>

      <div style="background:var(--site-color-bg-body);padding:10px;border-radius:6px">
        <div style="font-weight:600;margin-bottom:8px">Transfer / reclaim</div>
        <div style="display:flex;flex-direction:column;gap:8px">
          <input id="h_tx_to" type="number" placeholder="to_userid" />
          <input id="h_tx_amount" type="number" step="0.00000001" placeholder="amount" />
          <input id="h_tx_note" type="text" placeholder="note (optional)" />
          <button class="site-button black" onclick="hTransferCredits(event)">Transfer</button>
          <button class="site-button black" onclick="hRebuildPaths(event)" style="opacity:.85">Rebuild tree paths</button>
        </div>
      </div>
    </div>

    <div class="h-grid-2" style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-top:14px">
      <div style="background:var(--site-color-bg-body);padding:10px;border-radius:6px;min-height:280px">
        <div style="font-weight:600;margin-bottom:8px;display:flex;justify-content:space-between;align-items:center">
          <span>Hierarchy tree</span>
          <button class="site-button black" onclick="hRefreshAll(event)">Refresh</button>
        </div>
        <div id="h_tree" style="max-height:420px;overflow:auto;font-size:13px;line-height:1.6"></div>
      </div>
      <div style="background:var(--site-color-bg-body);padding:10px;border-radius:6px;min-height:280px">
        <div style="font-weight:600;margin-bottom:8px">Credit ledger</div>
        <div id="h_ledger" style="max-height:420px;overflow:auto;font-size:13px"></div>
      </div>
    </div>
  </div>

  <style>
    @media (max-width: 980px) {
      #wl_home_slider_items .wl-slide-fields {
        grid-template-columns: 1fr !important;
      }

      .wl-home-media-columns {
        grid-template-columns: 1fr !important;
      }
    }
  </style>

  <script>
    async function adminSaveSiteSettings(e){
      e.preventDefault();
      const fd = new FormData();
      fd.append('name', document.getElementById('adm_site_name').value);
      fd.append('url', document.getElementById('adm_site_url').value);
      fd.append('port', document.getElementById('adm_site_port').value);
      fd.append('maintenance', document.getElementById('adm_maintenance').value);
      fd.append('maintenance_message', document.getElementById('adm_maintenance_message').value);

      try {
        const r = await fetch('/api/adminUpdateInfo', { method: 'POST', body: fd });
        const j = await r.json();
        if(j.status === 'ok') toastr['success'](j.messages || 'Saved');
        else toastr['warning'](j.messages || 'Failed');
      } catch (err) {
        toastr['warning']('Request failed');
      }
    }

    async function adminUpdateUser(e){
      e.preventDefault();
      const userid = document.getElementById('adm_userid').value;
      if(!userid) return toastr['warning']('Missing userid');

      const fd = new FormData();
      fd.append('userid', userid);
      const bal = document.getElementById('adm_user_balance').value;
      const rank = document.getElementById('adm_user_rank').value;
      if(bal !== '') fd.append('balance', bal);
      if(rank !== '') fd.append('rank', rank);

      try {
        const r = await fetch('/api/adminUpdateUser', { method: 'POST', body: fd });
        const j = await r.json();
        if(j.status === 'ok') toastr['success'](j.messages || 'Updated');
        else toastr['warning'](j.messages || 'Failed');
      } catch (err) {
        toastr['warning']('Request failed');
      }
    }

    const hState = {
      me: null,
      treeNodes: [],
      ledgerRows: []
    };

    async function hApiGet(action, params = {}) {
      const q = new URLSearchParams(params).toString();
      const url = q ? `/api/${action}?${q}` : `/api/${action}`;
      const r = await fetch(url, { method: 'GET' });
      return r.json();
    }

    async function hApiPost(action, bodyObj = {}) {
      const fd = new FormData();
      Object.keys(bodyObj).forEach(k => {
        if (bodyObj[k] !== undefined && bodyObj[k] !== null) fd.append(k, bodyObj[k]);
      });
      const r = await fetch(`/api/${action}`, { method: 'POST', body: fd });
      return r.json();
    }

    function hTypeBadge(t) {
      if (t === 'admin') return '<span style="color:#ffd166">admin</span>';
      if (t === 'agent') return '<span style="color:#4cc9f0">agent</span>';
      return '<span style="color:#8f9bad">player</span>';
    }

    function hRenderTree(nodes) {
      const el = document.getElementById('h_tree');
      if (!nodes || !nodes.length) {
        el.innerHTML = '<div style="opacity:.7">No nodes found.</div>';
        return;
      }

      const byParent = {};
      for (const n of nodes) {
        const p = n.parent_userid === null || n.parent_userid === undefined ? 'root' : String(n.parent_userid);
        if (!byParent[p]) byParent[p] = [];
        byParent[p].push(n);
      }

      for (const k in byParent) {
        byParent[k].sort((a,b) => Number(a.userid) - Number(b.userid));
      }

      const roots = byParent['root'] || [];
      const out = [];

      const walk = (node, depth) => {
        const pad = depth * 16;
        const bal = Number(node.balance || 0).toFixed(2);
        out.push(
          `<div style="padding-left:${pad}px;border-left:${depth ? '1px solid rgba(255,255,255,.08)' : 'none'};margin:2px 0">
            <span style="font-weight:600">#${node.userid}</span> ${node.username || node.name || '[user]'} ${hTypeBadge(node.account_type)}
            <span style="opacity:.7"> | bal ${bal}</span>
          </div>`
        );
        const children = byParent[String(node.userid)] || [];
        children.forEach(ch => walk(ch, depth + 1));
      };

      roots.forEach(r => walk(r, 0));
      el.innerHTML = out.join('');
    }

    function hRenderLedger(rows) {
      const el = document.getElementById('h_ledger');
      if (!rows || !rows.length) {
        el.innerHTML = '<div style="opacity:.7">No transactions.</div>';
        return;
      }

      const html = rows.slice(0, 120).map(r => {
        const amt = Number(r.amount || 0).toFixed(2);
        const from = r.from_userid ? `#${r.from_userid} (${r.from_username || '-'})` : '-';
        const to = r.to_userid ? `#${r.to_userid} (${r.to_username || '-'})` : '-';
        const dt = new Date((Number(r.created_at || 0)) * 1000);
        return `<div style="border-bottom:1px solid rgba(255,255,255,.06);padding:8px 0">
          <div style="font-weight:600">${r.tx_type} <span style="opacity:.7">| ${amt}</span></div>
          <div style="opacity:.75">from ${from} -> to ${to}</div>
          <div style="opacity:.55;font-size:12px">${dt.toLocaleString()}</div>
        </div>`;
      }).join('');

      el.innerHTML = html;
    }

    async function hLoadMe() {
      const j = await hApiGet('hierarchyMe');
      if (j.status !== 'ok') throw new Error(j.message || 'hierarchyMe failed');
      hState.me = j.user;
      document.getElementById('h_stat_me').textContent = String(j.user.userid || '-');
    }

    async function hLoadStats() {
      const j = await hApiGet('hierarchyStats');
      if (j.status !== 'ok') throw new Error(j.message || 'hierarchyStats failed');
      document.getElementById('h_stat_volume').textContent = Number(j.volume_today || 0).toFixed(2);
      document.getElementById('h_stat_agents').textContent = String(j.agents || 0);
      document.getElementById('h_stat_players').textContent = String(j.players || 0);
    }

    async function hLoadTree() {
      const j = await hApiGet('hierarchyTree');
      if (j.status !== 'ok') throw new Error(j.message || 'hierarchyTree failed');
      hState.treeNodes = j.nodes || [];
      hRenderTree(hState.treeNodes);
    }

    async function hLoadLedger() {
      const j = await hApiGet('hierarchyTransactions', { limit: 150 });
      if (j.status !== 'ok') throw new Error(j.message || 'hierarchyTransactions failed');
      hState.ledgerRows = j.rows || [];
      hRenderLedger(hState.ledgerRows);
    }

    async function hRefreshAll(e) {
      if (e) e.preventDefault();
      try {
        await hLoadMe();
        await hLoadStats();
        await hLoadTree();
        await hLoadLedger();
      } catch (err) {
        toastr['warning'](String(err.message || err));
      }
    }

    async function hCreateAccount(e) {
      e.preventDefault();
      try {
        const payload = {
          account_type: document.getElementById('h_new_type').value,
          username: document.getElementById('h_new_username').value.trim(),
          email: document.getElementById('h_new_email').value.trim(),
          name: document.getElementById('h_new_name').value.trim(),
          password: document.getElementById('h_new_password').value
        };
        const j = await hApiPost('hierarchyCreateAccount', payload);
        if (j.status !== 'ok') throw new Error(j.message || 'Create failed');
        toastr['success'](`Created #${j.user.userid} (${j.user.account_type})`);
        await hRefreshAll();
      } catch (err) {
        toastr['warning'](String(err.message || err));
      }
    }

    async function hMintCredits(e) {
      e.preventDefault();
      try {
        const payload = {
          to_userid: document.getElementById('h_mint_to').value,
          amount: document.getElementById('h_mint_amount').value,
          note: document.getElementById('h_mint_note').value
        };
        const j = await hApiPost('hierarchyMintCredits', payload);
        if (j.status !== 'ok') throw new Error(j.message || 'Mint failed');
        toastr['success']('Credits minted');
        await hRefreshAll();
      } catch (err) {
        toastr['warning'](String(err.message || err));
      }
    }

    async function hTransferCredits(e) {
      e.preventDefault();
      try {
        const payload = {
          to_userid: document.getElementById('h_tx_to').value,
          amount: document.getElementById('h_tx_amount').value,
          note: document.getElementById('h_tx_note').value
        };
        const j = await hApiPost('hierarchyTransferCredits', payload);
        if (j.status !== 'ok') throw new Error(j.message || 'Transfer failed');
        toastr['success'](`Operation done (${j.tx_type || 'transfer'})`);
        await hRefreshAll();
      } catch (err) {
        toastr['warning'](String(err.message || err));
      }
    }

    async function hRebuildPaths(e) {
      e.preventDefault();
      try {
        const j = await hApiPost('hierarchyRebuildPaths', {});
        if (j.status !== 'ok') throw new Error(j.message || 'Rebuild failed');
        toastr['success'](j.message || 'Tree rebuilt');
        await hRefreshAll();
      } catch (err) {
        toastr['warning'](String(err.message || err));
      }
    }

    $(document).ready(() => {
      hRefreshAll();
    });
  </script>

  <div class="stats-container" id="admin-section-statistiques" data-admin-panel="statistiques">
    <div class="statss">
      <h5>Users</h5>
      <p class="all_users" id="all_users">0</p>
      <h4>
        <i style="color:var(--roulette-green)" class="fa fa-arrow-up"></i>
        <p style="color:var(--roulette-green)">+<span id="new_users"><?php echo $new_users; ?></span> this week</p>
      </h4>

      <div class="circle">
        <i class="fa fa-users"></i>
      </div>
    </div>

    <div class="statss">
      <h5>Bets</h5>
      <p class="all_bets">0</p>
      <h4>
        <i style="color:var(--roulette-green)" class="fa fa-arrow-up"></i>
        <p style="color:var(--roulette-green)">+<span id="new_bets">0</span> this week</p>
      </h4>

      <div class="circle">
        <i class="fa fa-dice"></i>
      </div>
    </div>

    <div class="statss">
      <h5>Deposits</h5>
      <p>$<?php echo $deposits['total']; ?></p>
      <h4>
        <i style="color:var(--roulette-green)" class="fa fa-arrow-up"></i>
        <p style="color:var(--roulette-green)">+$<span id="new_deposits"><?php echo $deposits2['total']; ?></span> this week</p>
      </h4>

      <div class="circle">
        <i class="fa fa-exchange-alt"></i>
      </div>
    </div>

    <div class="statss">
      <h5>Overall profit</h5>
      <p><?php if(!$isprofit) {echo '-$';}else{echo '$';} ?><?php echo $profit; ?></p>
      <h4 data-isprofit="<?php if(!$isprofit2) {echo 'false';}else{echo 'true';} ?>">
        <i class="fa fa-arrow-<?php if(!$isprofit2) {echo 'down';}else{echo 'up';} ?>"></i>
        <p><?php if(!$isprofit2) {echo '-$';}else{echo '$';} ?><?php echo $profit2; ?> this week</p>
      </h4>

      <div class="circle">
        <i class="fa fa-dollar-sign"></i>
      </div>
    </div>
  </div>




  <h3 id="admin-section-whitelabel" data-admin-panel="whitelabel" style="margin-top:36px">
    <span>White Label Control</span>
  </h3>

  <div class="statss" data-admin-panel="whitelabel" style="min-height:auto;padding-right:20px">
    <div class="wl-top-grid" style="display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:12px;margin-top:4px">
      <div style="background:var(--site-color-bg-body);padding:10px;border-radius:6px">
        <div style="font-weight:600;margin-bottom:8px">Branding</div>
        <div style="display:flex;flex-direction:column;gap:8px">
          <input id="wl_brand_name" type="text" placeholder="Brand name" />
          <input id="wl_brand_logo" type="text" placeholder="Logo URL (desktop)" />
          <input id="wl_brand_logo_min" type="text" placeholder="Logo URL (mobile)" />
          <input id="wl_theme_main" type="text" placeholder="Primary color (#3BC117)" />
          <input id="wl_theme_bg_body" type="text" placeholder="Background body color" />
          <input id="wl_theme_text" type="text" placeholder="Text color" />
        </div>
      </div>

      <div style="background:var(--site-color-bg-body);padding:10px;border-radius:6px">
        <div style="font-weight:600;margin-bottom:8px">Features</div>
        <div style="display:flex;flex-direction:column;gap:8px">
          <label><input id="wl_deposits_enabled" type="checkbox" checked /> Deposits enabled</label>
          <label><input id="wl_withdraws_enabled" type="checkbox" checked /> Withdraws enabled</label>
          <label><input id="wl_slots_enabled" type="checkbox" checked /> Slots enabled</label>
          <label><input id="wl_sportsbook_enabled" type="checkbox" checked /> Sportsbook enabled</label>
          <button class="site-button black" onclick="wlSaveAll(event)">Save White Label</button>
        </div>
      </div>

      <div style="background:var(--site-color-bg-body);padding:10px;border-radius:6px">
        <div style="font-weight:600;margin-bottom:8px">Provider APIs</div>
        <div style="display:flex;flex-direction:column;gap:8px">
          <input id="wl_provider_id" type="number" placeholder="Provider ID (empty=new)" />
          <input id="wl_provider_name" type="text" placeholder="Provider name" />
          <input id="wl_provider_url" type="text" placeholder="Provider URL" />
          <input id="wl_provider_key" type="text" placeholder="API key" />
          <input id="wl_provider_secret" type="text" placeholder="API secret" />
          <label><input id="wl_provider_status" type="checkbox" checked /> Provider enabled</label>
          <button class="site-button black" onclick="wlSaveProvider(event)">Save Provider</button>
        </div>
      </div>
    </div>

    <div class="wl-home-media-wrap" style="background:var(--site-color-bg-body);padding:12px;border-radius:6px;margin-top:12px">
      <div style="display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap">
        <div style="font-weight:700">Home Media</div>
        <div style="display:flex;gap:8px;flex-wrap:wrap">
          <button class="site-button black" onclick="wlAddSliderItem(event)">+ Add slide</button>
          <button class="site-button black" onclick="wlResetHomeMediaDefaults(event)">Reset defaults</button>
          <button class="site-button black" onclick="wlSaveHomeMedia(event)">Save Home Media</button>
        </div>
      </div>

      <div class="wl-home-media-columns" style="display:grid;grid-template-columns:minmax(0,1.2fr) minmax(0,1fr);gap:12px;margin-top:12px">
        <div style="background:rgba(0,0,0,.1);border:1px solid rgba(255,255,255,.08);border-radius:6px;padding:10px">
          <div style="font-weight:600;margin-bottom:8px">Main Slider (dynamic)</div>
          <div id="wl_home_slider_items" style="display:flex;flex-direction:column;gap:8px"></div>
        </div>

        <div style="background:rgba(0,0,0,.1);border:1px solid rgba(255,255,255,.08);border-radius:6px;padding:10px">
          <div style="font-weight:600;margin-bottom:8px">Section Images</div>
          <div style="display:flex;flex-direction:column;gap:8px">
            <input id="wl_home_section_slots_image" type="text" placeholder="Slots image URL" oninput="wlUpdateMediaPreview('wl_home_section_slots_image', 'wl_home_section_slots_preview')" />
            <img id="wl_home_section_slots_preview" src="" alt="" style="display:none;width:100%;max-height:92px;object-fit:cover;border-radius:6px;border:1px solid rgba(255,255,255,.1)" />

            <input id="wl_home_section_sportsbook_image" type="text" placeholder="Sportsbook image URL" oninput="wlUpdateMediaPreview('wl_home_section_sportsbook_image', 'wl_home_section_sportsbook_preview')" />
            <img id="wl_home_section_sportsbook_preview" src="" alt="" style="display:none;width:100%;max-height:92px;object-fit:cover;border-radius:6px;border:1px solid rgba(255,255,255,.1)" />

            <input id="wl_home_section_casino_crash_image" type="text" placeholder="Casino Crash image URL" oninput="wlUpdateMediaPreview('wl_home_section_casino_crash_image', 'wl_home_section_casino_crash_preview')" />
            <img id="wl_home_section_casino_crash_preview" src="" alt="" style="display:none;width:100%;max-height:92px;object-fit:cover;border-radius:6px;border:1px solid rgba(255,255,255,.1)" />

            <input id="wl_home_section_casino_dice_image" type="text" placeholder="Casino Dice image URL" oninput="wlUpdateMediaPreview('wl_home_section_casino_dice_image', 'wl_home_section_casino_dice_preview')" />
            <img id="wl_home_section_casino_dice_preview" src="" alt="" style="display:none;width:100%;max-height:92px;object-fit:cover;border-radius:6px;border:1px solid rgba(255,255,255,.1)" />

            <input id="wl_home_section_casino_plinko_image" type="text" placeholder="Casino Plinko image URL" oninput="wlUpdateMediaPreview('wl_home_section_casino_plinko_image', 'wl_home_section_casino_plinko_preview')" />
            <img id="wl_home_section_casino_plinko_preview" src="" alt="" style="display:none;width:100%;max-height:92px;object-fit:cover;border-radius:6px;border:1px solid rgba(255,255,255,.1)" />

            <input id="wl_home_section_casino_tower_image" type="text" placeholder="Casino Tower image URL" oninput="wlUpdateMediaPreview('wl_home_section_casino_tower_image', 'wl_home_section_casino_tower_preview')" />
            <img id="wl_home_section_casino_tower_preview" src="" alt="" style="display:none;width:100%;max-height:92px;object-fit:cover;border-radius:6px;border:1px solid rgba(255,255,255,.1)" />

            <input id="wl_home_section_casino_mines_image" type="text" placeholder="Casino Mines image URL" oninput="wlUpdateMediaPreview('wl_home_section_casino_mines_image', 'wl_home_section_casino_mines_preview')" />
            <img id="wl_home_section_casino_mines_preview" src="" alt="" style="display:none;width:100%;max-height:92px;object-fit:cover;border-radius:6px;border:1px solid rgba(255,255,255,.1)" />

            <input id="wl_home_section_casino_roulette_image" type="text" placeholder="Casino Roulette image URL" oninput="wlUpdateMediaPreview('wl_home_section_casino_roulette_image', 'wl_home_section_casino_roulette_preview')" />
            <img id="wl_home_section_casino_roulette_preview" src="" alt="" style="display:none;width:100%;max-height:92px;object-fit:cover;border-radius:6px;border:1px solid rgba(255,255,255,.1)" />
          </div>
        </div>
      </div>
    </div>

    <div class="wl-bottom-grid" style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-top:12px">
      <div style="background:var(--site-color-bg-body);padding:10px;border-radius:6px">
        <div style="font-weight:600;margin-bottom:8px">Providers list</div>
        <div id="wl_providers_list" style="max-height:240px;overflow:auto;font-size:13px"></div>
      </div>
      <div style="background:var(--site-color-bg-body);padding:10px;border-radius:6px">
        <div style="font-weight:600;margin-bottom:8px">Games visibility</div>
        <div style="font-size:12px;opacity:.75;margin-bottom:8px">Top Games (Home slider) - select up to 12 games</div>
        <div id="wl_top_games_selected" style="margin-bottom:8px"></div>
        <div style="display:flex;gap:8px;margin-bottom:8px">
          <input id="wl_games_search" type="text" placeholder="Search game/provider..." oninput="wlRenderGames()" />
          <button class="site-button black" onclick="wlRefreshGames(event)">Refresh</button>
        </div>
        <div id="wl_games_list" style="max-height:320px;overflow:auto;font-size:13px"></div>
      </div>
    </div>
  </div>

  <script>
    const wlHomeMediaDefaults = {
      slider_items: [
        { image: '/template/img/home/bigbanner.png', title: '', subtitle: '', ctaLabel: '', ctaLink: '' },
        { image: '/template/img/home/bigbanner2.png', title: '', subtitle: '', ctaLabel: '', ctaLink: '' },
        { image: '/template/img/home/bigbanner3.png', title: '', subtitle: '', ctaLabel: '', ctaLink: '' }
      ],
      sections: {
        home_section_slots_image: '/template/img/home/Slots.png',
        home_section_sportsbook_image: '/template/img/home/Live.png',
        home_section_casino_crash_image: '/template/img/home/Crash.png',
        home_section_casino_dice_image: '/template/img/home/Dice.png',
        home_section_casino_plinko_image: '/template/img/home/Plinko.png',
        home_section_casino_tower_image: '/template/img/home/Towers.png',
        home_section_casino_mines_image: '/template/img/home/Mines.png',
        home_section_casino_roulette_image: '/template/img/home/Roulette.png'
      }
    };
    const wlHomeSectionKeys = Object.keys(wlHomeMediaDefaults.sections);
    const wlState = {
      providers: [],
      games: [],
      topGames: [],
      runtime: { disabled_game_ids: [], disabled_providers: [] },
      homeSliderItems: JSON.parse(JSON.stringify(wlHomeMediaDefaults.slider_items))
    };

    function wlEsc(s){ return String(s == null ? '' : s).replace(/[&<>'"]/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;', "'":'&#39;', '"':'&quot;'}[c])); }

    function wlNormalizeSliderItems(raw) {
      if (!Array.isArray(raw)) return [];
      return raw
        .map((item) => ({
          image: String(item && item.image ? item.image : '').trim(),
          title: String(item && item.title ? item.title : '').trim(),
          subtitle: String(item && item.subtitle ? item.subtitle : '').trim(),
          ctaLabel: String(item && item.ctaLabel ? item.ctaLabel : '').trim(),
          ctaLink: String(item && item.ctaLink ? item.ctaLink : '').trim()
        }))
        .filter((item) => item.image !== '');
    }

    function wlUpdateMediaPreview(inputId, previewId) {
      const input = document.getElementById(inputId);
      const preview = document.getElementById(previewId);
      if (!input || !preview) return;
      const src = String(input.value || '').trim();
      if (!src) {
        preview.style.display = 'none';
        preview.removeAttribute('src');
        return;
      }
      preview.style.display = 'block';
      preview.src = src;
      preview.onerror = () => { preview.style.display = 'none'; };
    }

    function wlRefreshHomeMediaPreviews() {
      wlHomeSectionKeys.forEach((key) => wlUpdateMediaPreview(key, `${key}_preview`));
      (wlState.homeSliderItems || []).forEach((_, idx) => {
        wlUpdateMediaPreview(`wl_slider_image_${idx}`, `wl_slider_image_preview_${idx}`);
      });
    }

    function wlRenderHomeSliderItems() {
      const list = document.getElementById('wl_home_slider_items');
      if (!list) return;

      if (!Array.isArray(wlState.homeSliderItems) || wlState.homeSliderItems.length === 0) {
        wlState.homeSliderItems = JSON.parse(JSON.stringify(wlHomeMediaDefaults.slider_items));
      }

      list.innerHTML = wlState.homeSliderItems.map((item, idx) => `
        <div style="border:1px solid rgba(255,255,255,.09);border-radius:6px;padding:8px;background:rgba(0,0,0,.13)">
          <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px">
            <strong>Slide ${idx + 1}</strong>
            <div style="display:flex;gap:6px">
              <button type="button" class="site-button black" style="padding:4px 8px" onclick="wlMoveSliderItem(${idx}, -1)">Up</button>
              <button type="button" class="site-button black" style="padding:4px 8px" onclick="wlMoveSliderItem(${idx}, 1)">Down</button>
              <button type="button" class="site-button black" style="padding:4px 8px" onclick="wlRemoveSliderItem(${idx})">Delete</button>
            </div>
          </div>
          <div class="wl-slide-fields" style="display:grid;grid-template-columns:1fr 1fr;gap:8px">
            <input id="wl_slider_image_${idx}" type="text" placeholder="Image URL" value="${wlEsc(item.image)}" oninput="wlOnSliderFieldChange(${idx}, 'image', this.value)" />
            <input id="wl_slider_title_${idx}" type="text" placeholder="Title" value="${wlEsc(item.title)}" oninput="wlOnSliderFieldChange(${idx}, 'title', this.value)" />
            <input id="wl_slider_subtitle_${idx}" type="text" placeholder="Subtitle" value="${wlEsc(item.subtitle)}" oninput="wlOnSliderFieldChange(${idx}, 'subtitle', this.value)" />
            <input id="wl_slider_cta_label_${idx}" type="text" placeholder="CTA label" value="${wlEsc(item.ctaLabel)}" oninput="wlOnSliderFieldChange(${idx}, 'ctaLabel', this.value)" />
            <input id="wl_slider_cta_link_${idx}" type="text" placeholder="CTA link" value="${wlEsc(item.ctaLink)}" oninput="wlOnSliderFieldChange(${idx}, 'ctaLink', this.value)" style="grid-column:1 / span 2" />
          </div>
          <img id="wl_slider_image_preview_${idx}" src="${wlEsc(item.image)}" alt="" style="margin-top:8px;${item.image ? '' : 'display:none;'}width:100%;max-height:96px;object-fit:cover;border-radius:6px;border:1px solid rgba(255,255,255,.1)" />
        </div>
      `).join('');

      wlRefreshHomeMediaPreviews();
    }

    function wlOnSliderFieldChange(index, field, value) {
      const i = Number(index);
      if (Number.isNaN(i) || !wlState.homeSliderItems[i]) return;
      wlState.homeSliderItems[i][field] = String(value || '').trim();
      if (field === 'image') wlUpdateMediaPreview(`wl_slider_image_${i}`, `wl_slider_image_preview_${i}`);
    }

    function wlAddSliderItem(e) {
      if (e) e.preventDefault();
      wlState.homeSliderItems.push({ image: '', title: '', subtitle: '', ctaLabel: '', ctaLink: '' });
      wlRenderHomeSliderItems();
    }

    function wlRemoveSliderItem(index) {
      const i = Number(index);
      if (Number.isNaN(i) || !wlState.homeSliderItems[i]) return;
      wlState.homeSliderItems.splice(i, 1);
      if (wlState.homeSliderItems.length === 0) {
        wlState.homeSliderItems = JSON.parse(JSON.stringify(wlHomeMediaDefaults.slider_items));
      }
      wlRenderHomeSliderItems();
    }

    function wlMoveSliderItem(index, delta) {
      const i = Number(index);
      const d = Number(delta);
      if (Number.isNaN(i) || Number.isNaN(d)) return;
      const j = i + d;
      if (j < 0 || j >= wlState.homeSliderItems.length) return;
      const clone = wlState.homeSliderItems.slice();
      const tmp = clone[i];
      clone[i] = clone[j];
      clone[j] = tmp;
      wlState.homeSliderItems = clone;
      wlRenderHomeSliderItems();
    }

    function wlApplyHomeMediaFromSettings(wl) {
      try {
        wlState.homeSliderItems = wlNormalizeSliderItems(JSON.parse(String(wl.home_slider_items || '[]')));
      } catch (e) {
        wlState.homeSliderItems = [];
      }
      if (!wlState.homeSliderItems.length) {
        wlState.homeSliderItems = JSON.parse(JSON.stringify(wlHomeMediaDefaults.slider_items));
      }

      wlHomeSectionKeys.forEach((key) => {
        const el = document.getElementById(key);
        if (!el) return;
        el.value = String(wl[key] || wlHomeMediaDefaults.sections[key] || '');
      });

      wlRenderHomeSliderItems();
      wlRefreshHomeMediaPreviews();
    }

    async function wlLoad() {
      const r = await fetch('/api/adminGetWhiteLabel');
      const j = await r.json();
      if (j.status !== 'ok') throw new Error(j.message || 'Failed to load white label settings');

      const wl = j.white_label || {};
      document.getElementById('wl_brand_name').value = wl.brand_name || '';
      document.getElementById('wl_brand_logo').value = wl.brand_logo || '';
      document.getElementById('wl_brand_logo_min').value = wl.brand_logo_min || '';
      document.getElementById('wl_theme_main').value = wl.theme_main || '';
      document.getElementById('wl_theme_bg_body').value = wl.theme_bg_body || '';
      document.getElementById('wl_theme_text').value = wl.theme_text || '';
      document.getElementById('wl_deposits_enabled').checked = String(wl.deposits_enabled || '1') === '1';
      document.getElementById('wl_withdraws_enabled').checked = String(wl.withdraws_enabled || '1') === '1';
      document.getElementById('wl_slots_enabled').checked = String(wl.slots_enabled || '1') === '1';
      document.getElementById('wl_sportsbook_enabled').checked = String(wl.sportsbook_enabled || '1') === '1';
      wlApplyHomeMediaFromSettings(wl);
      wlState.topGames = [];
      try {
        const t = JSON.parse(String(wl.top_games_ids || '[]'));
        if (Array.isArray(t)) {
          wlState.topGames = t.map((x) => String(x || '').trim()).filter(Boolean);
        }
      } catch (e) {
        wlState.topGames = [];
      }

      wlState.providers = Array.isArray(j.providers) ? j.providers : [];
      wlState.runtime = j.runtime || wlState.runtime;
      wlRenderProviders();
      wlRenderTopGamesSelected();
    }

    function wlRenderProviders() {
      const el = document.getElementById('wl_providers_list');
      if (!wlState.providers.length) {
        el.innerHTML = '<div style="opacity:.7">No providers found.</div>';
        return;
      }

      el.innerHTML = wlState.providers.map((p, idx) => (
        `<div style="border-bottom:1px solid rgba(255,255,255,.06);padding:8px 0">
          <div style="font-weight:600">#${wlEsc(p.id)} ${wlEsc(p.name)}</div>
          <div style="opacity:.75">${wlEsc(p.url || '-')}</div>
          <div style="opacity:.75">status: ${Number(p.status) === 1 ? 'enabled' : 'disabled'}</div>
          <button class="site-button black wl-provider-edit" data-idx="${idx}" style="margin-top:6px">Edit</button>
        </div>`
      )).join('');

      el.querySelectorAll('.wl-provider-edit').forEach((btn) => {
        const idx = Number(btn.getAttribute('data-idx'));
        btn.onclick = () => wlFillProvider(wlState.providers[idx] || {});
      });
    }

    function wlFillProvider(p) {
      document.getElementById('wl_provider_id').value = p.id || '';
      document.getElementById('wl_provider_name').value = p.name || '';
      document.getElementById('wl_provider_url').value = p.url || '';
      document.getElementById('wl_provider_key').value = p.key || '';
      document.getElementById('wl_provider_secret').value = p.secret || '';
      document.getElementById('wl_provider_status').checked = Number(p.status) === 1;
    }

    async function wlSaveProvider(e) {
      e.preventDefault();
      try {
        const fd = new FormData();
        fd.append('id', document.getElementById('wl_provider_id').value || '0');
        fd.append('name', document.getElementById('wl_provider_name').value.trim());
        fd.append('url', document.getElementById('wl_provider_url').value.trim());
        fd.append('key', document.getElementById('wl_provider_key').value.trim());
        fd.append('secret', document.getElementById('wl_provider_secret').value.trim());
        fd.append('status', document.getElementById('wl_provider_status').checked ? '1' : '0');

        const r = await fetch('/api/adminSaveProvider', { method: 'POST', body: fd });
        const j = await r.json();
        if (j.status !== 'ok') throw new Error(j.message || 'Provider save failed');

        toastr['success'](j.message || 'Provider saved');
        await wlLoad();
      } catch (err) {
        toastr['warning'](String(err.message || err));
      }
    }

    async function wlRefreshGames(e) {
      if (e) e.preventDefault();
      const r = await fetch('/api/adminListGames');
      const j = await r.json();
      if (j.status !== 'ok') throw new Error(j.message || 'Games load failed');
      wlState.games = Array.isArray(j.games) ? j.games : [];
      wlState.runtime = j.runtime || wlState.runtime;
      wlRenderGames();
      wlRenderTopGamesSelected();
    }

    function wlRenderGames() {
      const q = (document.getElementById('wl_games_search').value || '').toLowerCase().trim();
      const el = document.getElementById('wl_games_list');
      const filtered = wlState.games.filter(g => {
        if (!q) return true;
        return String(g.title || '').toLowerCase().includes(q) || String(g.provider || '').toLowerCase().includes(q) || String(g.identifier2 || '').toLowerCase().includes(q);
      }).slice(0, 250);

      if (!filtered.length) {
        el.innerHTML = '<div style="opacity:.7">No games matched.</div>';
        return;
      }

      const topMap = new Set((wlState.topGames || []).map((x) => String(x).toLowerCase()));
      el.innerHTML = filtered.map(g => {
        const checked = g.enabled ? 'checked' : '';
        const topChecked = topMap.has(String(g.identifier2 || '').toLowerCase()) ? 'checked' : '';
        return `<label style="display:flex;justify-content:space-between;gap:8px;padding:6px 0;border-bottom:1px solid rgba(255,255,255,.04)">
          <span><strong>${wlEsc(g.title)}</strong><br/><span style="opacity:.7">${wlEsc(g.provider)} | ${wlEsc(g.identifier2)}</span></span>
          <span style="display:flex;gap:8px;align-items:center;white-space:nowrap">
            <span style="font-size:11px;opacity:.7">Top</span>
            <input type="checkbox" class="wl-top-toggle" data-id="${wlEsc(g.identifier2)}" ${topChecked} />
            <span style="font-size:11px;opacity:.7">On</span>
            <input type="checkbox" class="wl-game-toggle" data-id="${wlEsc(g.identifier2)}" data-provider="${wlEsc(g.provider)}" ${checked} />
          </span>
        </label>`;
      }).join('');

      el.querySelectorAll('.wl-game-toggle').forEach((box) => {
        box.onchange = async (evt) => {
          const id2 = evt.target.getAttribute('data-id') || '';
          const provider = evt.target.getAttribute('data-provider') || '';
          await wlToggleGame(id2, provider, !!evt.target.checked);
        };
      });
      el.querySelectorAll('.wl-top-toggle').forEach((box) => {
        box.onchange = (evt) => {
          const id2 = String(evt.target.getAttribute('data-id') || '');
          wlToggleTopGame(id2, !!evt.target.checked);
        };
      });
    }

    function wlToggleTopGame(identifier2, enabled) {
      const id = String(identifier2 || '').trim();
      if (!id) return;
      const map = new Map((wlState.topGames || []).map((x) => [String(x).toLowerCase(), String(x)]));
      if (enabled) {
        if (!map.has(id.toLowerCase()) && wlState.topGames.length >= 12) {
          toastr['warning']('Top Games is limited to 12 items.');
          wlRenderGames();
          return;
        }
        if (!map.has(id.toLowerCase())) wlState.topGames.push(id);
      } else {
        wlState.topGames = wlState.topGames.filter((x) => String(x).toLowerCase() !== id.toLowerCase());
      }
      wlRenderTopGamesSelected();
      wlRenderGames();
    }

    function wlRemoveTopGame(identifier2) {
      wlState.topGames = (wlState.topGames || []).filter((x) => String(x).toLowerCase() !== String(identifier2 || '').toLowerCase());
      wlRenderTopGamesSelected();
      wlRenderGames();
    }

    function wlRenderTopGamesSelected() {
      const el = document.getElementById('wl_top_games_selected');
      if (!el) return;
      const selected = (wlState.topGames || []).slice(0, 12);
      if (!selected.length) {
        el.innerHTML = '<div style="opacity:.7">No top games selected (fallback auto list will be used).</div>';
        return;
      }

      const byId = new Map((wlState.games || []).map((g) => [String(g.identifier2 || '').toLowerCase(), g]));
      el.innerHTML = selected.map((id) => {
        const g = byId.get(String(id).toLowerCase());
        const title = g ? g.title : id;
        return `<span style="display:inline-flex;align-items:center;gap:6px;background:#182030;border:1px solid #2d3f59;border-radius:999px;padding:4px 8px;margin:0 8px 8px 0;font-size:12px">
          ${wlEsc(title)}
          <button type="button" data-id="${wlEsc(id)}" style="background:transparent;border:0;color:#ff7d7d;cursor:pointer;font-size:14px;line-height:1">x</button>
        </span>`;
      }).join('');

      el.querySelectorAll('button[data-id]').forEach((btn) => {
        btn.onclick = () => wlRemoveTopGame(btn.getAttribute('data-id') || '');
      });
    }

    async function wlToggleGame(identifier2, provider, enabled) {
      try {
        const fd = new FormData();
        fd.append('identifier2', identifier2);
        fd.append('provider', provider);
        fd.append('enabled', enabled ? '1' : '0');
        fd.append('scope', 'game');
        const r = await fetch('/api/adminToggleGame', { method: 'POST', body: fd });
        const j = await r.json();
        if (j.status !== 'ok') {
          toastr['warning'](j.message || 'Update failed');
          await wlRefreshGames();
          return;
        }
        const g = wlState.games.find(x => String(x.identifier2) === String(identifier2));
        if (g) g.enabled = !!enabled;
      } catch (err) {
        toastr['warning'](String(err.message || err));
        await wlRefreshGames();
      }
    }

    function wlAppendHomeMediaToFormData(fd) {
      const slider = wlNormalizeSliderItems(wlState.homeSliderItems || []);
      if (!slider.length) {
        throw new Error('Please keep at least one slider item with a valid image URL.');
      }

      fd.append('home_slider_items', JSON.stringify(slider));
      wlHomeSectionKeys.forEach((key) => {
        const el = document.getElementById(key);
        fd.append(key, String(el && el.value ? el.value : '').trim());
      });
    }

    async function wlSaveHomeMedia(e) {
      if (e) e.preventDefault();
      try {
        const fd = new FormData();
        wlAppendHomeMediaToFormData(fd);

        const r = await fetch('/api/adminSaveWhiteLabel', { method: 'POST', body: fd });
        const j = await r.json();
        if (j.status !== 'ok') throw new Error(j.message || 'Save failed');
        toastr['success']('Home media saved');
        await wlLoad();
      } catch (err) {
        toastr['warning'](String(err.message || err));
      }
    }

    function wlResetHomeMediaDefaults(e) {
      if (e) e.preventDefault();
      wlState.homeSliderItems = JSON.parse(JSON.stringify(wlHomeMediaDefaults.slider_items));
      wlHomeSectionKeys.forEach((key) => {
        const el = document.getElementById(key);
        if (!el) return;
        el.value = wlHomeMediaDefaults.sections[key] || '';
      });
      wlRenderHomeSliderItems();
      wlRefreshHomeMediaPreviews();
      toastr['success']('Home media reset to defaults (not saved yet).');
    }

    async function wlSaveAll(e) {
      e.preventDefault();
      try {
        const fd = new FormData();
        fd.append('brand_name', document.getElementById('wl_brand_name').value.trim());
        fd.append('brand_logo', document.getElementById('wl_brand_logo').value.trim());
        fd.append('brand_logo_min', document.getElementById('wl_brand_logo_min').value.trim());
        fd.append('theme_main', document.getElementById('wl_theme_main').value.trim());
        fd.append('theme_bg_body', document.getElementById('wl_theme_bg_body').value.trim());
        fd.append('theme_text', document.getElementById('wl_theme_text').value.trim());
        fd.append('deposits_enabled', document.getElementById('wl_deposits_enabled').checked ? '1' : '0');
        fd.append('withdraws_enabled', document.getElementById('wl_withdraws_enabled').checked ? '1' : '0');
        fd.append('slots_enabled', document.getElementById('wl_slots_enabled').checked ? '1' : '0');
        fd.append('sportsbook_enabled', document.getElementById('wl_sportsbook_enabled').checked ? '1' : '0');
        fd.append('top_games_ids', JSON.stringify((wlState.topGames || []).slice(0, 12)));
        fd.append('name', document.getElementById('adm_site_name').value.trim());
        fd.append('url', document.getElementById('adm_site_url').value.trim());
        fd.append('port', document.getElementById('adm_site_port').value.trim());
        fd.append('maintenance', document.getElementById('adm_maintenance').value);
        fd.append('maintenance_message', document.getElementById('adm_maintenance_message').value.trim());
        wlAppendHomeMediaToFormData(fd);

        const r = await fetch('/api/adminSaveWhiteLabel', { method: 'POST', body: fd });
        const j = await r.json();
        if (j.status !== 'ok') throw new Error(j.message || 'Save failed');
        toastr['success']('White label settings saved');
      } catch (err) {
        toastr['warning'](String(err.message || err));
      }
    }

    $(document).ready(async () => {
      try {
        await wlLoad();
        await wlRefreshGames();
      } catch (err) {
        toastr['warning'](String(err.message || err));
      }
    });
  </script>

  <h3 data-admin-panel="retraits" style="margin-top:50px">
    <span>Withdraws requests</span>
  </h3>


  <div class="table-container dice-table lb-table admin-table" data-admin-panel="retraits">
    <div class="table-header">
      <div class="table-row">
        <div class="table-column text-left">User</div>
        <div class="table-column text-left">Amount</div>
        <div class="table-column text-left">Address</div>
        <div class="table-column text-left">Date</div>
        <div class="table-column text-left">Status</div>
      </div>
    </div>
    
    <div class="table-body">
      <?php 
        $DataBase = new DataBase(); 
        $User = new User();
        $Config = new Config();
        $Settings = $Config->settings();

        $msApi = $Config->api("mortalsoft");
        $msKey = (is_array($msApi) && isset($msApi["key"])) ? $msApi["key"] : "";
        $Config->check($msKey);
        $DataBase->Query('SELECT * FROM `withdraws` ORDER BY `id` ASC LIMIT 10');
        $DataBase->Execute();
        $transactions = $DataBase->ResultSet();
        foreach($transactions as $key => $transaction) {
      ?>

      <div class="table-row">
            <div class="table-column text-left">
              <div class="flex items-center height-full gap-1">
                  <img class="icon-small rounded-full" src="http://casino-site.test:8080/template/img/avatar1.png">
                  <div class="txt">
                    <p><?php echo $User->FindUserByID($transaction["userid"])["username"]; ?></p>
                    <span><?php echo $transaction["userid"]; ?></span>
                  </div>
                </div>
              </div>

              <div class="table-column text-left winn">
                <div><?php echo $transaction["amount"]; ?><i class="fa fa-coins"></i></div>
                <p><?php if($transaction["cryptovault"] != "") { echo $transaction["cryptovault"]; } else { echo $Settings["currency"]; } ?></p>
              </div>

              <div class="table-column text-left winn" style="font-size:12px;color:#8f9bad"><?php if($transaction["type"] == "crypto" || $transaction["type"] == "metamask") { echo $transaction["cryptoaddr"]; } else if($transaction["type"] == "creditcard") { echo $transaction["ccnum"]." ".$transaction["ccdate"];  } else if($transaction["type"]=="pix") { echo $transaction["toaddr"]; } ?></div>

              <div class="table-column text-left winn">
                <div><?php if($transaction["status"]==0) { echo "Waiting"; } else if ($transaction["status"]==1) { echo "Approved"; } else { echo "Declined"; } ?></div>
                <p><?php echo $transaction["date"]; ?></p>
              </div>

              <div class="table-column text-left winn" id="<?php echo $transaction["id"]; ?>" style="text-transform:capitalize">
                <button class="approve" onclick="processPayment(1, <?php echo $transaction["id"]; ?>);">Approve</button>
                <button class="decline" onclick="processPayment(2, <?php echo $transaction["id"]; ?>);">Decline</button>
              </div>
            </div>
    <?php } ?>
</div>
        </div>
  <h3 id="admin-section-users" data-admin-panel="utilisateurs" style="margin-top:50px">
    <span>Users</span>

    <input type="text" placeholder="Search by name" oninput="searchUsers(this.value)" />

    <div class="sort">
      <p>Sort by</p>
      <span data-active="true" id="sort_users_0" class="sortt" onclick="sortUsers(0)">Balance</span>
      <span data-active="false" id="sort_users_1" class="sortt" onclick="sortUsers(1)">Deposited</span>
      <span data-active="false" id="sort_users_2" class="sortt" onclick="sortUsers(2)">Withdrawn</span>
    </div>
  </h3>


  <div class="table-container dice-table lb-table admin-table" data-admin-panel="utilisateurs">
    <div class="table-header">
      <div class="table-row">
        <div class="table-column text-left">User</div>
        <div class="table-column text-left">Classic games</div>
        <div class="table-column text-left">Slots</div>
        <div class="table-column text-left">Balance</div>
        <div class="table-column text-left">Deposited</div>
        <div class="table-column text-left">Withdrawn</div>
        <div class="table-column text-left">Join date</div>
        <div class="table-column text-left"></div>
      </div>
    </div>
    
    <div class="table-body" id="users_table">
      <div class="table-row">
        <div class="table-column text-left">No players yet</div>
      </div>
    </div>
  </div>

  <button class="more" data-admin-panel="utilisateurs" onclick="loadMore()" id="load_more">Load more users</button>


    </div>
  </div>
</div>

<script>
	function processPayment(action, id) {
		event.preventDefault();

		var formData = new FormData();
		formData.append('status', action);
		formData.append('paymentid', id);
    formData.append('cookie', "<?php echo $_COOKIE['session']; ?>")

		fetch('/api/processPayment', {
			method: 'POST',
			body: formData,
		})
		.then(response => response.json())
		.then(data => {
			if (data.status == "ok") {
				toastr['success'](data.messages, '', {
					timeOut: 3000,
					extendedTimeOut: 0
				});
				
				setTimeout(function() {
					location.reload();
				}, 3000);
			} else {
				toastr['warning'](data.messages, '', {
					timeOut: 3000,
					extendedTimeOut: 0
				});
			}
		})
		.catch(error => {
			toastr['warning']("Something went wrong!", '', {
				timeOut: 3000,
				extendedTimeOut: 0
			});
		});
	}

  function setAdminPanel(panelName) {
    const items = document.querySelectorAll('[data-admin-panel]');
    items.forEach((el) => {
      const p = el.getAttribute('data-admin-panel');
      el.style.display = (p === panelName) ? '' : 'none';
    });

    const tabs = document.querySelectorAll('.admin-side-link[data-admin-tab]');
    tabs.forEach((btn) => {
      const isActive = btn.getAttribute('data-admin-tab') === panelName;
      btn.classList.toggle('is-active', isActive);
    });
  }

  function initAdminTabs() {
    const tabs = document.querySelectorAll('.admin-side-link[data-admin-tab]');
    tabs.forEach((btn) => {
      btn.addEventListener('click', () => {
        const target = btn.getAttribute('data-admin-tab') || 'general';
        setAdminPanel(target);
      });
    });

    setAdminPanel('general');
  }

  $(document).ready(() => {
    initAdminTabs();
  });
</script>
