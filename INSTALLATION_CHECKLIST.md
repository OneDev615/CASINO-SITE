# Casino Site - Installation Checklist & Quick Reference

## ✅ PRE-INSTALLATION (What You Already Have)

- ✅ Node.js v24.15.0 installed
- ✅ Casino site code cloned
- ✅ Database schema file created: `database_schema.sql`
- ✅ Installation guide created: `WINDOWS_LARAGON_SETUP.md`
- ✅ Server startup scripts created: `start_server.bat` and `start_server.ps1`

---

## 📋 INSTALLATION CHECKLIST

### Phase 1: Laragon Setup (15 minutes)
- [ ] Download Laragon Full from https://laragon.org/download
- [ ] Run installer and install Apache + MySQL + PHP
- [ ] Launch Laragon application
- [ ] Click "Start All" - verify Apache and MySQL are green

### Phase 2: Casino Site Directory (5 minutes)
- [ ] Add casino site to Laragon as project
- [ ] Verify website loads in browser at http://casino-site.test/

### Phase 3: Database Setup (10 minutes) ⚠️ CRITICAL
- [ ] Open MySQL via Laragon → Database → Open MySQL Shell
- [ ] Run: `source C:/Users/benbrwa1/Documents/CAZ/CASINO-SITE/database_schema.sql;`
- [ ] Verify all tables created: `USE casino; SHOW TABLES;`
- [ ] Check site config: `SELECT * FROM info;`

### Phase 4: Configuration (5 minutes)
- [ ] Review `core/sql.php` - should be correct (no changes needed)
- [ ] Edit `server/config.js`:
  - [ ] Update `url` field (line ~4) to your local domain
  - [ ] Verify `database` credentials (lines 32-36) match MySQL
  - [ ] Leave email/reCAPTCHA as-is for testing

### Phase 5: Start Services (2 minutes)
- [ ] Laragon running with Apache + MySQL green
- [ ] Open PowerShell in casino root directory
- [ ] Run: `cd server && npm start`
- [ ] Verify: "Server listening on port 2053" message appears

### Phase 6: Verify & Test (5 minutes)
- [ ] Browser: Navigate to http://casino-site.test/
- [ ] Press F12, check Console for Socket.IO messages
- [ ] Try to create account (test end-to-end connection)
- [ ] Verify data in MySQL: `SELECT COUNT(*) FROM users;`

---

## 🚀 QUICK COMMANDS REFERENCE

### Start Services
```powershell
# Terminal 1: Keep Laragon running
# Open Laragon → Click "Start All"

# Terminal 2: Start Node.js server
cd C:\Users\benbrwa1\Documents\CAZ\CASINO-SITE\server
npm start
```

### Check Database
```powershell
# Open MySQL
mysql -u root

# In MySQL:
USE casino;
SHOW TABLES;
SELECT * FROM info;
SELECT COUNT(*) FROM users;
```

### Check Ports
```powershell
# Verify port 2053 is listening
netstat -ano | findstr :2053
```

### Clear Node Cache
```powershell
cd server
del node_modules -Recurse -Force
npm install
npm start
```

---

## 🔧 CONFIGURATION FILES QUICK REFERENCE

### 1. Database Credentials: `core/sql.php`
```php
define("DB_HOST", "localhost");     // MySQL host
define("DB_USER", "root");          // MySQL user
define("DB_PASS", "");              // MySQL password (empty for Laragon default)
define("DB_NAME", "casino");        // Database name
```
**Status:** ✅ Already correct for Laragon

### 2. Node.js Config: `server/config.js`
Key lines to customize:
- **Line 4**: `url: 'http://localhost'` - Change to your local domain
- **Line 32-36**: Database config - Should be correct (localhost, root, empty password, casino)
- **Line 9-18**: Email settings - Use test values or your Gmail
- **Line 22**: reCAPTCHA - Test keys provided (works for local development)

### 3. Frontend Socket: `template/js/app.js` (Line 471)
**Status:** ✅ Auto-connects to current host, no manual changes needed

---

## 📱 TABLE REFERENCE

| Module | Main Tables |
|--------|------------|
| **Users** | users, users_logins, users_sessions, users_binds, users_changes |
| **Transactions** | users_transactions, users_trades, users_transfers, withdraws |
| **Games** | coinflip_bets, crash_bets, dice_bets, roulette_bets, jackpot_bets, plinko_bets, tower_bets, minesweeper_bets, unbox_opens, slots_bets |
| **Rewards** | users_rewards, referral_codes, referral_uses, referral_deposited, referral_wagered, link_keys |
| **Support** | support_tickets, support_messages |
| **Config** | info, apis, currencies, custom_tokens, crypto_addresses, bannedip |

---

## 🐛 COMMON ISSUES & FIXES

| Issue | Solution |
|-------|----------|
| **Database connection error** | Check MySQL is running in Laragon. Verify credentials in core/sql.php |
| **Node.js won't connect** | Verify server is running. Check browser console for Socket.IO errors. Verify port 2053 is free. |
| **Website shows "Invalid License"** | Expected for local testing. Can be ignored or disabled in Config.class.php |
| **Port 2053 in use** | Change `server_port` in server/config.js to unused port (e.g., 2054) |
| **Laragon won't start** | Check Task Manager for port conflicts. Try different ports in Laragon → Preferences |
| **"npm not found" error** | Node.js/npm not installed or not in PATH. Reinstall Node.js from https://nodejs.org/ |

---

## 📊 INSTALLATION FLOWCHART

```
START
  ↓
Install Laragon ✓
  ↓
Place Casino Site Code ✓
  ↓
Create Database via SQL ← CRITICAL
  ↓
Verify Tables Exist
  ↓
Configure server/config.js
  ↓
Start Laragon (Apache + MySQL)
  ↓
Start Node.js Server
  ↓
Test in Browser (localhost)
  ↓
Verify Socket.IO Connection
  ↓
SUCCESS! 🎉
```

---

## 📚 HELPFUL LINKS

- **Laragon Documentation**: https://laragon.org/docs/
- **Node.js Documentation**: https://nodejs.org/en/docs/
- **MySQL Documentation**: https://dev.mysql.com/doc/
- **MortalSoft Support**: https://t.me/mortalsoft
- **Get Slot Games API**: https://mortalsoft.net
- **reCAPTCHA Setup**: https://www.google.com/recaptcha/admin
- **Stripe Keys**: https://dashboard.stripe.com/
- **PaymentWall Keys**: https://www.paymentwall.com/

---

## 🎯 NEXT STEPS AFTER BASIC SETUP

1. **Customize Site Settings**
   - Edit `info` table in MySQL Workbench
   - Change site name, URL, affiliate rates, etc.

2. **Add Payment Gateway Keys**
   - Stripe: https://stripe.com/
   - PaymentWall: https://www.paymentwall.com/
   - NowPayments: https://nowpayments.io/
   - Store keys in `apis` table

3. **Get Slot Games API**
   - Order from https://mortalsoft.net
   - Get API key and secret
   - Add to `apis` table (name: 'mortalsoft')

4. **Configure Email (Gmail)**
   - Create Gmail app-specific password
   - Update `server/config.js` mailer settings
   - Test with account recovery email

5. **Set Up reCAPTCHA**
   - Go to https://www.google.com/recaptcha/admin
   - Create new site (domain: casino-site.test)
   - Add keys to `server/config.js`

6. **Production Deployment** (Later)
   - Setup SSL certificates
   - Configure real domain name
   - Enable PM2 for auto-restart
   - Setup backups
   - Optimize database performance

---

## 💾 BACKUP IMPORTANT FILES

Keep backups of:
- `database_schema.sql` - Database structure
- `server/config.js` - Configuration
- `core/sql.php` - Database credentials
- Entire casino codebase (already in Git)

---

**Last Updated:** April 24, 2026

For support or questions: https://t.me/mortalsoft
