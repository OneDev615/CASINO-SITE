<?php
global $Other;

$rank = intval($user['rank'] ?? 0);
$accountType = strtolower(strval($user['account_type'] ?? ''));
if($accountType === '') {
  if(in_array($rank, array(1, 100), true)) $accountType = 'admin';
  else if($rank === 2) $accountType = 'agent';
  else $accountType = 'player';
}

$isAdmin = ($accountType === 'admin' || in_array($rank, array(1, 100), true));
$isAgent = ($accountType === 'agent');
$isManager = ($isAdmin || $isAgent);

$level = $Other->calculateLevel($user['xp'] ?? 0);
$levelPercent = 0;
if(($level['next'] - $level['start']) > 0) {
  $levelPercent = $Other->roundedToFixed((($level['have'] - $level['start']) / ($level['next'] - $level['start'])) * 100, 2);
}

$transactions = is_array($stats['transactions'] ?? null) ? $stats['transactions'] : array();
$transfers = is_array($stats['transfers'] ?? null) ? $stats['transfers'] : array();

$totalBets = 0;
$totalWins = 0;
if(is_array($stats['stats'] ?? null)) {
  foreach($stats['stats'] as $s) {
    $service = strval($s['service'] ?? '');
    $amount = floatval($s['amount'] ?? 0);
    if(substr($service, -4) === '_bet') $totalBets += abs($amount);
    if(substr($service, -4) === '_win') $totalWins += abs($amount);
  }
}
$netProfit = $totalWins - $totalBets;
?>

<link rel="stylesheet" type="text/css" href="/template/css/profile.css" />

<script type="text/javascript">
  function rpEscape(v) {
    return String(v == null ? '' : v)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#039;');
  }

  function rpFormatAmount(v) {
    const n = Number(v || 0);
    if(!Number.isFinite(n)) return '0.00';
    return n.toFixed(2);
  }

  function rpToggleTab(tab) {
    $('.rp-tab-btn').attr('data-active', 'false');
    $('.rp-tab-btn[data-tab="' + tab + '"]').attr('data-active', 'true');

    $('.rp-tab').removeClass('active');
    $('.rp-tab[data-tab="' + tab + '"]').addClass('active');

    if(tab === 'team') rpLoadHierarchyTree();
    if(tab === 'credits') rpLoadHierarchyStats();
    if(tab === 'ledger') rpLoadHierarchyLedger();
  }

  function rpSyncProfileChecks() {
    ['sounds', 'anonymous', 'private'].forEach(function(name) {
      const checked = $('input[type="checkbox"][data-setting="' + name + '"]').is(':checked');
      $('.rp-check[data-setting="' + name + '"]').attr('data-check', checked ? 'true' : 'false');
    });
  }

  function rpToggleSetting(name) {
    const el = $('input[type="checkbox"][data-setting="' + name + '"]');
    if(!el.length) return;
    el.trigger('click');
    setTimeout(rpSyncProfileChecks, 80);
  }

  async function rpApiGet(action, query) {
    const qs = query ? ('&' + new URLSearchParams(query).toString()) : '';
    const res = await fetch('/api/' + action + '?_=' + Date.now() + qs, { credentials: 'same-origin' });
    return await res.json();
  }

  async function rpApiPost(action, data) {
    const fd = new FormData();
    Object.keys(data || {}).forEach(function(k){ fd.append(k, data[k]); });
    const res = await fetch('/api/' + action, { method: 'POST', body: fd, credentials: 'same-origin' });
    return await res.json();
  }

  async function rpLoadHierarchyStats() {
    const target = document.getElementById('rp_stats_cards');
    if(!target) return;
    target.innerHTML = '<div class="rp-empty">Loading...</div>';

    try {
      const j = await rpApiGet('hierarchyStats');
      if(j.status !== 'ok') throw new Error(j.message || 'Unable to load stats');

      const html = [];
      html.push('<div class="rp-kpi"><span>Volume today</span><strong>' + rpFormatAmount(j.volume_today) + '</strong></div>');
      if(j.agents !== undefined) html.push('<div class="rp-kpi"><span>Agents</span><strong>' + rpEscape(j.agents) + '</strong></div>');
      if(j.players !== undefined) html.push('<div class="rp-kpi"><span>Players</span><strong>' + rpEscape(j.players) + '</strong></div>');
      if(j.direct_children !== undefined) html.push('<div class="rp-kpi"><span>Direct children</span><strong>' + rpEscape(j.direct_children) + '</strong></div>');
      target.innerHTML = html.join('');
    } catch(e) {
      target.innerHTML = '<div class="rp-empty">Failed to load statistics.</div>';
    }
  }

  async function rpLoadHierarchyTree() {
    const body = document.getElementById('rp_team_rows');
    if(!body) return;
    body.innerHTML = '<tr><td colspan="6" class="rp-empty">Loading...</td></tr>';

    try {
      const j = await rpApiGet('hierarchyTree');
      if(j.status !== 'ok') throw new Error(j.message || 'Unable to load hierarchy');
      const nodes = Array.isArray(j.nodes) ? j.nodes : [];
      if(nodes.length === 0) {
        body.innerHTML = '<tr><td colspan="6" class="rp-empty">No linked accounts yet.</td></tr>';
        return;
      }

      body.innerHTML = nodes.map(function(n){
        return '<tr>' +
          '<td>#' + rpEscape(n.userid) + '</td>' +
          '<td>' + rpEscape(n.username || n.name || '-') + '</td>' +
          '<td><span class="rp-type rp-type-' + rpEscape((n.account_type || 'player').toLowerCase()) + '">' + rpEscape(n.account_type || 'player') + '</span></td>' +
          '<td>' + rpEscape(n.parent_userid || '-') + '</td>' +
          '<td>' + rpFormatAmount(n.balance || 0) + '</td>' +
          '<td>' + ((String(n.is_active) === '1') ? 'Active' : 'Disabled') + '</td>' +
        '</tr>';
      }).join('');
    } catch(e) {
      body.innerHTML = '<tr><td colspan="6" class="rp-empty">Unable to load team tree.</td></tr>';
    }
  }

  async function rpLoadHierarchyLedger() {
    const body = document.getElementById('rp_ledger_rows');
    if(!body) return;
    body.innerHTML = '<tr><td colspan="7" class="rp-empty">Loading...</td></tr>';

    try {
      const j = await rpApiGet('hierarchyTransactions', { limit: 100 });
      if(j.status !== 'ok') throw new Error(j.message || 'Unable to load ledger');
      const rows = Array.isArray(j.rows) ? j.rows : [];
      if(rows.length === 0) {
        body.innerHTML = '<tr><td colspan="7" class="rp-empty">No credit operations found.</td></tr>';
        return;
      }

      body.innerHTML = rows.map(function(r){
        const date = r.created_at ? new Date(Number(r.created_at) * 1000).toLocaleString() : '-';
        return '<tr>' +
          '<td>#' + rpEscape(r.id) + '</td>' +
          '<td>' + rpEscape(r.tx_type || '-') + '</td>' +
          '<td>' + rpEscape(r.from_username || r.from_userid || '-') + '</td>' +
          '<td>' + rpEscape(r.to_username || r.to_userid || '-') + '</td>' +
          '<td>' + rpFormatAmount(r.amount || 0) + '</td>' +
          '<td>' + rpEscape(r.status || '-') + '</td>' +
          '<td>' + rpEscape(date) + '</td>' +
        '</tr>';
      }).join('');
    } catch(e) {
      body.innerHTML = '<tr><td colspan="7" class="rp-empty">Unable to load ledger history.</td></tr>';
    }
  }

  async function rpHandleCreateAccount(ev) {
    ev.preventDefault();
    const form = ev.currentTarget;
    const btn = form.querySelector('button[type="submit"]');
    btn.disabled = true;

    try {
      const j = await rpApiPost('hierarchyCreateAccount', {
        username: form.username.value.trim(),
        email: form.email.value.trim(),
        password: form.password.value,
        name: form.name.value.trim(),
        account_type: form.account_type.value
      });
      if(j.status !== 'ok') throw new Error(j.message || 'Failed to create account');
      toastr['success']('Account created successfully.');
      form.reset();
      rpLoadHierarchyTree();
      rpLoadHierarchyStats();
    } catch(e) {
      toastr['error'](e.message || 'Create account failed');
    } finally {
      btn.disabled = false;
    }
  }

  async function rpHandleTransfer(ev) {
    ev.preventDefault();
    const form = ev.currentTarget;
    const btn = form.querySelector('button[type="submit"]');
    btn.disabled = true;

    try {
      const j = await rpApiPost('hierarchyTransferCredits', {
        to_userid: form.to_userid.value.trim(),
        amount: form.amount.value.trim(),
        note: form.note.value.trim()
      });
      if(j.status !== 'ok') throw new Error(j.message || 'Transfer failed');
      toastr['success']('Transfer completed.');
      form.reset();
      rpLoadHierarchyStats();
      rpLoadHierarchyLedger();
      rpLoadHierarchyTree();
    } catch(e) {
      toastr['error'](e.message || 'Transfer failed');
    } finally {
      btn.disabled = false;
    }
  }

  async function rpHandleMint(ev) {
    ev.preventDefault();
    const form = ev.currentTarget;
    const btn = form.querySelector('button[type="submit"]');
    btn.disabled = true;

    try {
      const j = await rpApiPost('hierarchyMintCredits', {
        to_userid: form.to_userid.value.trim(),
        amount: form.amount.value.trim(),
        note: form.note.value.trim()
      });
      if(j.status !== 'ok') throw new Error(j.message || 'Mint failed');
      toastr['success']('Credits minted.');
      form.reset();
      rpLoadHierarchyStats();
      rpLoadHierarchyLedger();
      rpLoadHierarchyTree();
    } catch(e) {
      toastr['error'](e.message || 'Mint failed');
    } finally {
      btn.disabled = false;
    }
  }

  $(document).ready(function(){
    const hash = (window.location.hash || '').replace('#', '');
    const hasTab = $('.rp-tab-btn[data-tab="' + hash + '"]').length > 0;
    rpToggleTab(hasTab ? hash : 'overview');

    setTimeout(rpSyncProfileChecks, 120);
    setTimeout(rpSyncProfileChecks, 900);

    if($('.rp-manager-zone').length > 0) {
      rpLoadHierarchyStats();
      rpLoadHierarchyTree();
      rpLoadHierarchyLedger();
    }
  });
</script>

<div class="role-profile">
  <section class="rp-hero">
    <img src="/template/img/profile.png" alt="" class="rp-hero-bg" />
    <div class="rp-hero-overlay"></div>

    <div class="rp-user">
      <img src="<?php echo htmlspecialchars($user['avatar']); ?>" alt="Avatar" class="rp-avatar" />
      <div class="rp-user-meta">
        <h2><?php echo htmlspecialchars($user['name']); ?></h2>
        <p>ID #<?php echo htmlspecialchars($user['userid']); ?> | <?php echo strtoupper($accountType); ?></p>
      </div>
    </div>

    <div class="rp-level">
      <div class="rp-level-head">
        <span>Lv. <?php echo intval($level['level']); ?></span>
        <span>Next: <?php echo intval($level['level']) + 1; ?></span>
      </div>
      <div class="rp-level-bar">
        <div style="width:<?php echo max(0, min(100, floatval($levelPercent))); ?>%"></div>
      </div>
    </div>
  </section>

  <nav class="rp-tabs-nav">
    <button class="rp-tab-btn" data-tab="overview" onclick="rpToggleTab('overview')">Overview</button>
    <button class="rp-tab-btn" data-tab="activity" onclick="rpToggleTab('activity')">Activity</button>
    <button class="rp-tab-btn" data-tab="settings" onclick="rpToggleTab('settings')">Settings</button>
    <?php if($isManager) { ?>
      <button class="rp-tab-btn" data-tab="team" onclick="rpToggleTab('team')">Team</button>
      <button class="rp-tab-btn" data-tab="credits" onclick="rpToggleTab('credits')">Credits</button>
      <button class="rp-tab-btn" data-tab="ledger" onclick="rpToggleTab('ledger')">Ledger</button>
    <?php } ?>
  </nav>

  <section class="rp-tab" data-tab="overview">
    <div class="rp-cards">
      <article class="rp-card">
        <h3>Wallet</h3>
        <div class="rp-kpi-list">
          <div class="rp-kpi"><span>Current balance</span><strong><?php echo $Other->getFormatAmountString($user['balance'] ?? 0); ?></strong></div>
          <div class="rp-kpi"><span>Total bets</span><strong><?php echo $Other->getFormatAmountString($totalBets); ?></strong></div>
          <div class="rp-kpi"><span>Total wins</span><strong><?php echo $Other->getFormatAmountString($totalWins); ?></strong></div>
          <div class="rp-kpi"><span>Net result</span><strong class="<?php echo ($netProfit >= 0) ? 'rp-pos' : 'rp-neg'; ?>"><?php echo $Other->getFormatAmountString($netProfit); ?></strong></div>
        </div>
      </article>

      <article class="rp-card">
        <h3>Role details</h3>
        <div class="rp-meta-grid">
          <div><span>Account type</span><strong><?php echo htmlspecialchars($accountType); ?></strong></div>
          <div><span>Rank</span><strong><?php echo intval($rank); ?></strong></div>
          <div><span>Transfer daily limit</span><strong><?php echo $Other->getFormatAmountString($user['transfer_daily_limit'] ?? 0); ?></strong></div>
          <div><span>Transfer single limit</span><strong><?php echo $Other->getFormatAmountString($user['transfer_single_limit'] ?? 0); ?></strong></div>
          <div><span>Commission</span><strong><?php echo number_format((floatval($user['commission_bps'] ?? 0) / 100), 2); ?>%</strong></div>
          <div><span>Created</span><strong><?php echo $Other->makeDate($user['time_create']); ?></strong></div>
        </div>
      </article>

      <article class="rp-card">
        <h3>Self exclusion</h3>
        <p class="rp-muted">Use this when you want to temporarily block betting and risky actions.</p>
        <div class="rp-inline-actions">
          <button class="site-button purple self_exclision" data-exclusion="24hours">24h</button>
          <button class="site-button purple self_exclision" data-exclusion="7days">7d</button>
          <button class="site-button purple self_exclision" data-exclusion="30days">30d</button>
        </div>
      </article>
    </div>
  </section>

  <section class="rp-tab" data-tab="activity">
    <div class="rp-cards">
      <article class="rp-card rp-full">
        <h3>Recent transactions</h3>
        <div class="rp-table-wrap">
          <table class="rp-table">
            <thead>
              <tr>
                <th>ID</th>
                <th>Service</th>
                <th>Amount</th>
                <th>Date</th>
              </tr>
            </thead>
            <tbody>
              <?php if(sizeof($transactions) > 0) { ?>
                <?php foreach($transactions as $t) { ?>
                  <tr>
                    <td>#<?php echo intval($t['id']); ?></td>
                    <td><?php echo htmlspecialchars(ucfirst(str_replace('_', ' ', $t['service']))); ?></td>
                    <td class="<?php echo (floatval($t['amount']) < 0) ? 'rp-neg' : 'rp-pos'; ?>">
                      <?php echo $Other->getFormatAmountString($t['amount']); ?>
                    </td>
                    <td><?php echo $Other->makeDate($t['time']); ?></td>
                  </tr>
                <?php } ?>
              <?php } else { ?>
                <tr><td colspan="4" class="rp-empty">No transactions found.</td></tr>
              <?php } ?>
            </tbody>
          </table>
        </div>
      </article>

      <article class="rp-card rp-full">
        <h3>Recent transfers</h3>
        <div class="rp-table-wrap">
          <table class="rp-table">
            <thead>
              <tr>
                <th>ID</th>
                <th>From</th>
                <th>To</th>
                <th>Amount</th>
                <th>Date</th>
              </tr>
            </thead>
            <tbody>
              <?php if(sizeof($transfers) > 0) { ?>
                <?php foreach($transfers as $t) { ?>
                  <tr>
                    <td>#<?php echo intval($t['id']); ?></td>
                    <td><?php echo ($t['from_userid'] == $user['userid']) ? 'You' : intval($t['from_userid']); ?></td>
                    <td><?php echo ($t['to_userid'] == $user['userid']) ? 'You' : intval($t['to_userid']); ?></td>
                    <td><?php echo $Other->getFormatAmountString($t['amount']); ?></td>
                    <td><?php echo $Other->makeDate($t['time']); ?></td>
                  </tr>
                <?php } ?>
              <?php } else { ?>
                <tr><td colspan="5" class="rp-empty">No transfers found.</td></tr>
              <?php } ?>
            </tbody>
          </table>
        </div>
      </article>
    </div>
  </section>

  <section class="rp-tab" data-tab="settings">
    <div class="rp-cards">
      <article class="rp-card rp-full">
        <h3>Profile settings</h3>
        <div class="rp-setting-row">
          <div>
            <h4>Sounds</h4>
            <p class="rp-muted">Enable game sounds and effects.</p>
          </div>
          <input type="checkbox" class="field_element_input change-setting" data-setting="sounds">
          <button type="button" class="rp-check" data-setting="sounds" data-check="false" onclick="rpToggleSetting('sounds')"><span></span></button>
        </div>

        <div class="rp-setting-row">
          <div>
            <h4>Anonymous mode</h4>
            <p class="rp-muted">Hide your avatar and display name in shared areas.</p>
          </div>
          <input type="checkbox" class="field_element_input change-setting" data-setting="anonymous">
          <button type="button" class="rp-check" data-setting="anonymous" data-check="false" onclick="rpToggleSetting('anonymous')"><span></span></button>
        </div>

        <div class="rp-setting-row">
          <div>
            <h4>Private profile</h4>
            <p class="rp-muted">Restrict what other users can see.</p>
          </div>
          <input type="checkbox" class="field_element_input change-setting" data-setting="private">
          <button type="button" class="rp-check" data-setting="private" data-check="false" onclick="rpToggleSetting('private')"><span></span></button>
        </div>
      </article>
    </div>
  </section>

  <?php if($isManager) { ?>
  <section class="rp-tab rp-manager-zone" data-tab="team">
    <div class="rp-cards">
      <article class="rp-card">
        <h3>Create child account</h3>
        <form class="rp-form" onsubmit="rpHandleCreateAccount(event)">
          <div class="rp-form-grid">
            <label>Name<input type="text" name="name" required></label>
            <label>Username<input type="text" name="username" required></label>
            <label>Email<input type="email" name="email" required></label>
            <label>Password<input type="password" name="password" required></label>
            <label>Type
              <select name="account_type">
                <?php if($isAdmin) { ?><option value="admin">Admin</option><?php } ?>
                <option value="agent">Agent</option>
                <option value="player" selected>Player</option>
              </select>
            </label>
          </div>
          <button type="submit" class="site-button purple">Create account</button>
        </form>
      </article>

      <article class="rp-card rp-full">
        <h3>Hierarchy tree</h3>
        <div class="rp-table-wrap">
          <table class="rp-table">
            <thead>
              <tr>
                <th>User ID</th>
                <th>Username</th>
                <th>Type</th>
                <th>Parent</th>
                <th>Balance</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody id="rp_team_rows">
              <tr><td colspan="6" class="rp-empty">Loading...</td></tr>
            </tbody>
          </table>
        </div>
      </article>
    </div>
  </section>

  <section class="rp-tab rp-manager-zone" data-tab="credits">
    <div class="rp-cards">
      <article class="rp-card rp-full">
        <h3>Credit statistics</h3>
        <div id="rp_stats_cards" class="rp-kpi-list">
          <div class="rp-empty">Loading...</div>
        </div>
      </article>

      <article class="rp-card">
        <h3>Transfer credits</h3>
        <form class="rp-form" onsubmit="rpHandleTransfer(event)">
          <div class="rp-form-grid">
            <label>To user ID<input type="number" min="1" name="to_userid" required></label>
            <label>Amount<input type="number" min="0.01" step="0.01" name="amount" required></label>
            <label class="rp-col-2">Note<input type="text" name="note" maxlength="255"></label>
          </div>
          <button type="submit" class="site-button purple">Send credits</button>
        </form>
      </article>

      <?php if($isAdmin) { ?>
      <article class="rp-card">
        <h3>Mint credits (Admin)</h3>
        <form class="rp-form" onsubmit="rpHandleMint(event)">
          <div class="rp-form-grid">
            <label>Target user ID<input type="number" min="1" name="to_userid" required></label>
            <label>Amount<input type="number" min="0.01" step="0.01" name="amount" required></label>
            <label class="rp-col-2">Note<input type="text" name="note" maxlength="255"></label>
          </div>
          <button type="submit" class="site-button purple">Mint now</button>
        </form>
      </article>
      <?php } ?>
    </div>
  </section>

  <section class="rp-tab rp-manager-zone" data-tab="ledger">
    <div class="rp-cards">
      <article class="rp-card rp-full">
        <h3>Credits ledger</h3>
        <div class="rp-table-wrap">
          <table class="rp-table">
            <thead>
              <tr>
                <th>ID</th>
                <th>Type</th>
                <th>From</th>
                <th>To</th>
                <th>Amount</th>
                <th>Status</th>
                <th>Date</th>
              </tr>
            </thead>
            <tbody id="rp_ledger_rows">
              <tr><td colspan="7" class="rp-empty">Loading...</td></tr>
            </tbody>
          </table>
        </div>
      </article>
    </div>
  </section>
  <?php } ?>
</div>
