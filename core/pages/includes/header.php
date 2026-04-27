<?php
  $headerUsername = trim(strval($user['username'] ?? ($user['name'] ?? 'User')));
  $headerBalance = number_format(floatval($user['balance'] ?? 0), 2, '.', '');
?>

<div class="header-max">
	<div class="header layout flex">
		<!---<img class="logobg" src="<?php echo $site['root'];?>template/img/logobg.svg"> --->

		<div class="header-logo justify-center">
			<a class="justify-center flex" href="<?php echo $site['root'];?>">
				<img src="<?php echo htmlspecialchars($site['brand_logo'] ?? ($site['root'].'template/img/logogg.png'), ENT_QUOTES); ?>">
			</a>
		</div>
		
		<div class="header-menu-top flex items-center justify-between small-menu">
			<div class="header-top-spacer"></div>

			
			
			<!-- <div class="flex items-center gap-2 height-full pr-2"> -->
				<?php if($user){ ?>
				<!--<div class="level-bar flex items-center gap-1">
					<div class="text-bold">Lvl. <span id="level_count">0</span></div>
					
					<div class="progress-container rounded-0">
						<div class="progress-bar transition-2 linear rounded-0" id="level_bar" style="width: 0%;"></div>
						<div class="progress-content flex justify-center items_center text-bold"><span id="level_have">0</span> / <span id="level_next">100</span></div>
					</div>
				</div>-->
				
				<!-- <div class="pointer" data-modal="show" data-id="#modal_auth_settings"><i class="fa fa-cog" aria-hidden="true"></i></div> -->
				
				<!-- <div class="pointer" data-modal="show" data-id="#modal_auth_logout"><i class="fa fa-sign-out" aria-hidden="true"></i></div> -->
				<?php } ?>
			<!-- </div> -->
		</div>
		
		<div class="header-menu-bottom flex items-center justify-between big-menu">
			<div class="inline-block" style="height:50px">
				<!-- <div class="header-menu-button inline-block mr-2">
					<a href="<?php echo $site['root'];?>roulette">
						<div class="header-side-button flex items-center <?php if($paths[0] == 'roulette') echo 'active';?>">
							<img src="<?php echo $site['root'];?>template/img/side-bar/roulette.png">
							<div class="ml-1">Roulette</div>
						</div>
					</a>
				</div>
				<div class="header-menu-button inline-block mr-2">
					<a href="<?php echo $site['root'];?>crash">
						<div class="header-side-button flex items-center <?php if($paths[0] == 'crash') echo 'active';?>">
							<img src="<?php echo $site['root'];?>template/img/side-bar/crash.png">
							<div class="ml-1">Crash</div>
						</div>
					</a>
				</div>
				<div class="header-menu-button inline-block mr-2">
					<a href="<?php echo $site['root'];?>jackpot">
						<div class="header-side-button flex items-center <?php if($paths[0] == 'jackpot') echo 'active';?>">
							<img src="<?php echo $site['root'];?>template/img/side-bar/jackpot.png">
							<div class="ml-1">Jackpot</div>
						</div>
					</a>
				</div>
				<div class="header-menu-button inline-block mr-2">
					<a href="<?php echo $site['root'];?>coinflip">
						<div class="header-side-button flex items-center <?php if($paths[0] == 'coinflip') echo 'active';?>">
							<img src="<?php echo $site['root'];?>template/img/side-bar/coinflip.png">
							<div class="ml-1">Coinflip</div>
						</div>
					</a>
				</div>
				<div class="header-menu-button inline-block mr-2">
					<a href="<?php echo $site['root'];?>dice">
						<div class="header-side-button flex items-center <?php if($paths[0] == 'dice') echo 'active';?>">
							<img src="<?php echo $site['root'];?>template/img/side-bar/dice.png">
							<div class="ml-1">Dice</div>
						</div>
					</a>
				</div>
				<div class="header-menu-button inline-block mr-2">
					<a href="<?php echo $site['root'];?>unbox">
						<div class="header-side-button flex items-center <?php if($paths[0] == 'unbox') echo 'active';?>">
							<img src="<?php echo $site['root'];?>template/img/side-bar/unbox.png">
							<div class="ml-1">Unbox</div>
						</div>
					</a>
				</div>
				<div class="header-menu-button inline-block mr-2">
					<a href="<?php echo $site['root'];?>minesweeper">
						<div class="header-side-button flex items-center <?php if($paths[0] == 'minesweeper') echo 'active';?>">
							<img src="<?php echo $site['root'];?>template/img/side-bar/minesweeper.png">
							<div class="ml-1">Minesweeper</div>
						</div>
					</a>
				</div>
				<div class="header-menu-button inline-block mr-2">
					<a href="<?php echo $site['root'];?>tower">
						<div class="header-side-button flex items-center <?php if($paths[0] == 'tower') echo 'active';?>">
							<img src="<?php echo $site['root'];?>template/img/side-bar/tower.png">
							<div class="ml-1">Tower</div>
						</div>
					</a>
				</div>
				<div class="header-menu-button inline-block mr-2">
					<a href="<?php echo $site['root'];?>plinko">
						<div class="header-side-button flex items-center <?php if($paths[0] == 'plinko') echo 'active';?>">
							<img src="<?php echo $site['root'];?>template/img/side-bar/plinko.png">
							<div class="ml-1">Plinko</div>
						</div>
					</a> 

					
				</div>-->
				<?php
					$casino_array = array('home', 'roulette', 'crash', 'jackpot', 'coinflip', 'dice', 'unbox', 'minesweeper', 'tower', 'plinko');
				?>

				<a href="<?php echo $site['root'];?>home" class="big-link <?php if(in_array($paths[0], $casino_array)) echo 'active';?>">Casino</a>
				<?php if(!isset($site['features']) || !isset($site['features']['slots_enabled']) || $site['features']['slots_enabled']) { ?>
				<a href="<?php echo $site['root'];?>slots" class="big-link <?php if($paths[0] == 'slots' || $paths[0] == 'slots_game') echo 'active';?>">Slots</a>
				<?php } ?>
				<?php if(!isset($site['features']) || !isset($site['features']['sportsbook_enabled']) || $site['features']['sportsbook_enabled']) { ?>
				<a href="<?php echo $site['root'];?>sportsbook" class="big-link <?php if($paths[0] == 'sportsbook') echo 'active';?>">Sportsbook</a>
				<?php } ?>
				<!-- <a href="<?php echo $site['root'];?>esports" class="big-link <?php if($paths[0] == 'esports') echo 'active';?>">Esports</a> -->
			</div>
			
			<div class="flex items-center gap-2 height-full pr-2">
				<?php if($user){ ?>
				<!-- <a class="header-panel" href="<?php echo $site['root'];?>deposit">
					<div class="bg-light rounded-1 b-l2 pl-2 pr-2 flex items-center justify-center height-full">
						<div class="coins mr-1"></div>
						<span class="balance">0.00</span>
					</div>
				</a> -->
				<div class="header-panel bg-light rounded-1 flex items-center justify-center">
					<?php if(!isset($site['features']) || !isset($site['features']['withdraws_enabled']) || $site['features']['withdraws_enabled']) { ?>
					<a href="/withdraw" class="rb site-button black height-full flex justify-center items-center pt-0 pb-0" style="line-height:30px; background-color: #00b549 !important;font-weight:600">Withdraw</a>
					<?php } ?>
				</div>
				<a role="button" style="float:left;line-height: 20px;margin: 15px 0px;display: flex;-webkit-box-align: center;align-items: center;-webkit-box-pack: center;justify-content: center;border-radius: 3px;padding: 0px 14px;transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1) 0s;border-width: 0px 0px 2px;border-top-style: initial;border-right-style: initial;border-left-style: initial;border-image: initial;border-bottom-style: solid;font-size: 14px;white-space: nowrap;overflow: hidden;cursor: pointer;border-color: rgb(41, 149, 84);box-shadow: rgb(51 193 108 / 15%) 0px 4px 4px;line-height: 30px;background-color: #00b549 !important;font-weight: 600;" class="rb" id="rake" data-modal="show" data-id="#modal_rake">Rakeback</a>
				<div class="balance-wallet-wrap">
					<button type="button" class="balance-box wallet-trigger" onclick="toggleWalletSummary(event, 'wallet_popover')">
						<div style="float:left; margin: 9px 0">
							<i class="fa fa-coins"></i>
							<span class="balance"><?php echo $headerBalance; ?></span>
							<span class="wallet-currency"><?php echo htmlspecialchars($site['currency'] ?? 'TND', ENT_QUOTES); ?></span>
							<span class="balance-hidden" style="display:none">(In play)</span>
						</div>
						<span class="wallet-expand">Details</span>
					</button>
					<div class="wallet-popover" id="wallet_popover" data-active="false" onclick="event.stopPropagation()">
						<div class="wallet-popover-title">Wallet</div>
						<div class="wallet-current-row">Balance: <span class="balance"><?php echo $headerBalance; ?></span> <?php echo htmlspecialchars($site['currency'] ?? 'TND', ENT_QUOTES); ?></div>
						<div class="wallet-stats">
							<div><span id="wallet_total_deposit">0.00</span><small>Deposits</small></div>
							<div><span id="wallet_total_withdraw">0.00</span><small>Withdraws</small></div>
						</div>
						<div class="wallet-actions">
							<a href="<?php echo $site['root'];?>deposit">Deposit</a>
							<a href="<?php echo $site['root'];?>withdraw">Withdraw</a>
							<a href="<?php echo $site['root'];?>profile">Profile</a>
						</div>
						<div class="wallet-recent" id="wallet_recent">Loading...</div>
					</div>
				</div>
			
				<!-- <a class="header-panel" href="<?php echo $site['root'];?>profile">
					<div class="bg-main-transparent rounded-1 b-l2 pl-2 pr-2 flex items-center justify-center height-full">
						<img class="rounded-full" src="<?php echo $user['avatar'];?>">
						
						<div class="ml-2"><?php echo $user['name'];?></div>
					</div>
				</a> -->
				<script type="text/javascript">
					const closeHeaderPopups = () => {
						['user_drp', 'user_drp_mobile', 'wallet_popover', 'wallet_popover_mobile'].forEach((popupId) => {
							const node = document.getElementById(popupId);
							if (node) node.setAttribute('data-active', 'false');
						});
					}

					const renderWalletSummary = (id, data) => {
						const root = document.getElementById(id);
						if (!root) return;

						const depEl = root.querySelector('[id^="wallet_total_deposit"]');
						const witEl = root.querySelector('[id^="wallet_total_withdraw"]');
						const listEl = root.querySelector('[id^="wallet_recent"]');

						if (depEl) depEl.textContent = parseFloat(data.total_deposit || 0).toFixed(2);
						if (witEl) witEl.textContent = parseFloat(data.total_withdraw || 0).toFixed(2);

						if (listEl) {
							const rows = Array.isArray(data.recent) ? data.recent : [];
							if (rows.length === 0) {
								listEl.innerHTML = '<div class="wallet-empty">No recent transactions</div>';
							} else {
								listEl.innerHTML = rows.map((t) => {
									const isNeg = parseFloat(t.amount) < 0;
									const cls = isNeg ? 'is-neg' : 'is-pos';
									const val = (isNeg ? '' : '+') + parseFloat(t.amount).toFixed(2);
									return '<div class="wallet-tx '+cls+'"><span>'+String(t.service || 'transaction')+'</span><strong>'+val+'</strong></div>';
								}).join('');
							}
						}
					}

					const loadWalletSummary = async (id) => {
						try {
							const r = await fetch('/api/wallet_summary', { credentials: 'same-origin' });
							const j = await r.json();
							if (j && j.status === 'ok') renderWalletSummary(id, j.data || {});
						} catch (err) {}
					}

					const toggleDrpById = (e, id) => {
						e.stopPropagation();
						var el = document.getElementById(id);
						if (!el) return;
						let isActive = el.getAttribute('data-active') == 'true';
						closeHeaderPopups();
						if (!isActive) el.setAttribute('data-active', 'true');
					}

					const toggleUserDrp = (e) => toggleDrpById(e, 'user_drp');
					const toggleMobileUserDrp = (e) => toggleDrpById(e, 'user_drp_mobile');
					const toggleWalletSummary = (e, id) => {
						toggleDrpById(e, id);
						const el = document.getElementById(id);
						if (el && el.getAttribute('data-active') === 'true') loadWalletSummary(id);
					}
				</script>
				<div class="user-av">
					<a href="<?php echo $site['root'];?>profile">
						<img class="rounded-full av" src="<?php echo $user['avatar'];?>">
					</a>

					<div class="progress-circle p2" data-progress="0" id="level_progress" data-isover50="true" style="--progress:0; --size: 38px; --color: var(--site-color-main)">
					  <div class="left-half-clipper">
					    <div class="first50-bar"></div>
					    <div class="value-bar"></div>
					  </div>
					</div>
					
					<div class="ml-2">
						<p class="username">@<?php echo htmlspecialchars($headerUsername, ENT_QUOTES); ?></p>
						<p class="level">Level <span id="level_count">0</span></p>
					</div>



					<div class="wissman-gradient">
						<p>0%</p>
						<div class="g"><div style="width:0%"></div></div>
						<img src="/template/img/crown1.png" alt="" />
					</div>

					<i class="fa fa-angle-down user-dropdown" onclick="toggleUserDrp(event)"></i>

					<div class="drp" id="user_drp" data-active="false">
						<a href="<?php echo $site['root'];?>profile">
							<div>My profile</div>
						</a>
						<div data-modal="show" data-id="#modal_auth_settings">Settings</div>
						<div data-modal="show" data-id="#modal_auth_logout">Sign out</div>
					</div>
				</div>
				<?php }else{ ?>
				<div class="header-panel rounded-1 flex items-center justify-center">
					<button class="login-button site-button black height-full flex justify-center items-center pt-0 pb-0" data-modal="show" data-id="#modal_auth">Login</button>
				</div>
				<?php } ?>
			</div>
		</div>
	</div>
</div>

<div class="header-min">
	<div class="header layout flex">
		<div class="header-logo justify-center">
			<a class="justify-center flex" href="<?php echo $site['root'];?>">
				<img src="<?php echo htmlspecialchars($site['brand_logo_min'] ?? ($site['root'].'template/img/logo.png'), ENT_QUOTES); ?>">
			</a>
		</div>
		
		<div class="header-min-actions flex items-center justify-end gap-2 height-full pr-2">
			<?php if($user && (!isset($site['features']) || !isset($site['features']['deposits_enabled']) || $site['features']['deposits_enabled'])){ ?>
			<div class="balance-wallet-wrap">
				<button type="button" class="header-panel mobile-balance-pill bg-light rounded-1 b-l2 pl-2 pr-2 flex items-center justify-center wallet-trigger" onclick="toggleWalletSummary(event, 'wallet_popover_mobile')">
					<i class="fa fa-coins" style="margin:4px 4px 0 0;font-size:13px"></i>
					<span class="balance" style="font-weight:600"><?php echo $headerBalance; ?></span>
					<span class="wallet-currency"><?php echo htmlspecialchars($site['currency'] ?? 'TND', ENT_QUOTES); ?></span>
				</button>
				<div class="wallet-popover wallet-popover-mobile" id="wallet_popover_mobile" data-active="false" onclick="event.stopPropagation()">
					<div class="wallet-popover-title">Wallet</div>
					<div class="wallet-current-row">Balance: <span class="balance"><?php echo $headerBalance; ?></span> <?php echo htmlspecialchars($site['currency'] ?? 'TND', ENT_QUOTES); ?></div>
					<div class="wallet-stats">
						<div><span id="wallet_total_deposit_mobile">0.00</span><small>Deposits</small></div>
						<div><span id="wallet_total_withdraw_mobile">0.00</span><small>Withdraws</small></div>
					</div>
					<div class="wallet-actions">
						<a href="<?php echo $site['root'];?>deposit">Deposit</a>
						<a href="<?php echo $site['root'];?>withdraw">Withdraw</a>
						<a href="<?php echo $site['root'];?>profile">Profile</a>
					</div>
					<div class="wallet-recent" id="wallet_recent_mobile">Loading...</div>
				</div>
			</div>
			<div class="mobile-user-menu">
				<button type="button" class="mobile-user-avatar <?php echo !empty($user['avatar']) ? 'has-avatar' : ''; ?>" onclick="toggleMobileUserDrp(event)">
					<?php if(!empty($user['avatar'])) { ?>
					<img class="mobile-avatar-img" src="<?php echo $user['avatar'];?>" onerror="this.style.display='none';this.parentElement.classList.remove('has-avatar');">
					<?php } ?>
					<span class="mobile-avatar-fallback"><?php echo strtoupper(substr(trim($user['name'] ?? 'U'), 0, 1)); ?></span>
				</button>
				<span class="mobile-user-name">@<?php echo htmlspecialchars($headerUsername, ENT_QUOTES); ?></span>
				<span class="mobile-user-caret" onclick="toggleMobileUserDrp(event)"></span>
				<div class="drp" id="user_drp_mobile" data-active="false">
					<a href="<?php echo $site['root'];?>profile">
						<div>My profile</div>
					</a>
					<div data-modal="show" data-id="#modal_auth_settings">Settings</div>
					<div data-modal="show" data-id="#modal_auth_logout">Sign out</div>
				</div>
			</div>
			<?php }else{ ?>
			<div class="header-panel rounded-1 flex items-center justify-center">
				<button class="site-button black height-full flex justify-center items-center pt-0 pb-0" data-modal="show" data-id="#modal_auth">LOGIN</button>
			</div>
			<?php } ?>
		</div>
	</div>
</div>
