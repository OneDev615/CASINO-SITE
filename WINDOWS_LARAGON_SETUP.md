# Windows Installation Guide - Casino Site with Laragon

## Prerequisites Check
- [ ] Windows 10/11 installed
- [ ] Node.js v24.15.0 installed (verify: `node -v` in terminal)
- [ ] npm installed (verify: `npm -v` in terminal)
- [ ] ~2GB free disk space

## Phase 1: Install Laragon (10-15 minutes)

### Step 1.1: Download Laragon
1. Go to https://laragon.org/download
2. Download the **Full** version (includes PHP, MySQL, Apache, Nginx)
3. Choose the portable or installer version (installer recommended for beginners)

### Step 1.2: Install Laragon
1. Run the installer
2. Choose installation path (default: `C:\laragon\` is fine)
3. Check the boxes:
   - ✓ Apache
   - ✓ MySQL
   - ✓ PHP (version 7.2 or higher)
   - ✓ Composer (optional but recommended)
4. Click Install
5. Wait for installation to complete (~5-10 minutes)

### Step 1.3: Verify Laragon Works
1. Launch Laragon application
2. Click **Start All** button
3. Verify both **Apache** and **MySQL** show green status indicators
4. Keep Laragon running (you'll need it throughout)

---

## Phase 2: Set Up Casino Site Directory

### Step 2.1: Clone/Place Repository
1. Your casino repository is already at:
   ```
   C:\Users\benbrwa1\Documents\CAZ\CASINO-SITE\
   ```
2. If using Laragon's virtual host feature (recommended):
   - Open Laragon Control Panel
   - Click **Add Project** → navigate to your CASINO-SITE folder
   - Laragon will auto-create virtual host `casino-site.test`
   
3. **Alternative**: Copy to Laragon's www folder:
   ```
   Copy: C:\Users\benbrwa1\Documents\CAZ\CASINO-SITE
   To:   C:\laragon\www\casino-site
   ```

### Step 2.2: Verify Web Access
1. Open browser → go to:
   - If using virtual host: `http://casino-site.test/`
   - If copied to www: `http://localhost/casino-site/`
2. You should see the casino homepage (or an error - that's okay for now, we need the database first)

---

## Phase 3: Create & Populate Database (CRITICAL)

### Step 3.1: Open MySQL Command Line
**Option A: Via Laragon (Easiest)**
1. Open Laragon Control Panel
2. Click **Database** menu
3. Select **Open MySQL Shell** (or MySQL Command Line Client)
4. Terminal window opens connected to MySQL

**Option B: Via Command Prompt**
1. Open PowerShell or Command Prompt
2. Run:
   ```powershell
   cd C:\laragon\bin\mysql\mysql-8.0-win
   mysql -u root -p
   ```
3. Press Enter (default password is empty)

### Step 3.2: Import Database Schema
1. In the MySQL terminal, run:
   ```sql
   source C:/Users/benbrwa1/Documents/CAZ/CASINO-SITE/database_schema.sql;
   ```
   
   **OR** if the above doesn't work, use backslashes:
   ```sql
   source C:\\Users\\benbrwa1\\Documents\\CAZ\\CASINO-SITE\\database_schema.sql;
   ```

2. Wait for completion - you should see:
   ```
   Query OK, X rows affected
   ```

### Step 3.3: Verify Database Created
1. In MySQL terminal, run:
   ```sql
   USE casino;
   SHOW TABLES;
   ```

2. You should see 50+ tables listed (users, users_logins, coinflip_bets, etc.)
3. Run additional verification:
   ```sql
   SELECT * FROM `info`;
   ```
   Should return the site configuration row

4. Exit MySQL:
   ```sql
   EXIT;
   ```

---

## Phase 4: Configure PHP Application

### Step 4.1: Verify PHP Database Config
1. Open file: `core/sql.php`
2. Verify it contains (should already be correct):
   ```php
   define("DB_HOST", "localhost");
   define("DB_USER", "root");
   define("DB_PASS", "");
   define("DB_NAME", "casino");
   ```
3. **No changes needed** - defaults match Laragon setup

### Step 4.2: Verify PHP Config
1. Open file: `core/config.php`
2. No manual changes needed - it auto-loads from database `info` table

---

## Phase 5: Configure Node.js Server

### Step 5.1: Edit server/config.js
1. Open file: `server/config.js`
2. Find these lines and update as needed:

**Line ~4: Set your local URL**
```javascript
// Change FROM:
url: 'https://demo.mortalsoft.online',
// Change TO:
url: 'http://casino-site.test',  // Or http://localhost:8080 if not using virtual host
```

**Line ~10-18: Email Configuration (OPTIONAL - can use placeholders)**
```javascript
mailer: {
    service: 'gmail',
    email: 'verify@demo.gg',  // Use your email or leave as-is for testing
    password: '453543354-'    // Use app-specific password or leave as-is
},
```

**Line ~32-36: Database Config (VERIFY - should already be correct)**
```javascript
database: {
    database : 'casino',
    host : 'localhost',
    user : 'root',
    password : ''
},
```

**Line ~22: reCAPTCHA (OPTIONAL - test keys work for local testing)**
```javascript
recaptcha: {
    private_key: '6Lcewn8nAAAAAGlheLEcEnwH-EV5p5mLm_PD1i-x'
},
```

3. Save the file

### Step 5.2: Verify Node Dependencies
Run in PowerShell/CMD:
```powershell
cd C:\Users\benbrwa1\Documents\CAZ\CASINO-SITE\server
npm list
```
Should show all dependencies installed (you don't need to run `npm install` - already done)

---

## Phase 6: Start Services

### Step 6.1: Ensure Laragon is Running
1. Laragon Control Panel should be open
2. Click **Start All** if not already running
3. Verify Apache (green) and MySQL (green) indicators

### Step 6.2: Start Node.js Server
1. Open **PowerShell** (right-click → Run as Administrator)
2. Navigate to server directory:
   ```powershell
   cd C:\Users\benbrwa1\Documents\CAZ\CASINO-SITE\server
   ```

3. Start Node.js:
   ```powershell
   npm start
   ```

4. You should see output:
   ```
   Server listening on port 2053
   ```

5. **Keep this terminal open** - the server must stay running
6. To stop: Press `Ctrl+C`

---

## Phase 7: Test the Installation

### Step 7.1: Load Website
1. Open browser
2. Navigate to:
   - Virtual host: `http://casino-site.test/`
   - Direct: `http://localhost/casino-site/`
3. Casino homepage should load

### Step 7.2: Check Browser Console
1. Press **F12** to open Developer Tools
2. Go to **Console** tab
3. Look for Socket.IO connection messages:
   - ✓ "Socket connected" = Good
   - ✗ "404 not found socket.io" = Node.js server not running

### Step 7.3: Test Account Creation (if available)
1. Try to create an account
2. Check `users` table in MySQL:
   ```sql
   USE casino;
   SELECT COUNT(*) FROM users;
   ```
   Should increase by 1 if registration successful

---

## Troubleshooting

### Laragon Won't Start
- Check Windows Task Manager → Services tab
- MySQL and Apache might have port conflicts
- Try different ports: Laragon → Preferences → Ports
- Restart computer and try again

### Database Connection Error
- Verify MySQL is running (Laragon green indicator)
- Verify database `casino` exists:
  ```sql
  SHOW DATABASES;
  ```
- Check `core/sql.php` credentials match

### Node.js Server Won't Connect
- Verify server is running (npm start terminal)
- Check firewall: Windows Defender → Firewall → Allow apps → Allow Node.js
- Verify port 2053 is free:
  ```powershell
  netstat -ano | findstr :2053
  ```

### Website Shows "Invalid License" Error
- This is expected for local testing
- Edit `core/classes/Config.class.php` line ~85 to skip license check for localhost
- Or add your site to the excluded list in the check function

### Port 2053 Already in Use
- Edit `server/config.js` → change `server_port: 2053` to another port (e.g., 2054)
- Also update `server/config.js` → socket connection URL if needed

---

## Next Steps

1. **Customize Site Settings**:
   - Edit database `info` table to customize site name, URL, affiliate rates, etc.

2. **Add API Keys**:
   - Get Stripe, PaymentWall, NowPayments, Metamask keys from respective providers
   - Insert into `apis` table

3. **Get Slot Games API**:
   - Order from https://mortalsoft.net
   - Get your API key and update `apis` table

4. **Install PM2 for Production** (optional):
   ```powershell
   npm install -g pm2
   pm2 start C:\Users\benbrwa1\Documents\CAZ\CASINO-SITE\server\server.js
   pm2 save
   ```

5. **Enable SSL for Production**:
   - Generate SSL certificates
   - Update Laragon/server configuration
   - Change URLs from http to https

---

## Support

For issues or questions:
- **MortalSoft Telegram**: https://t.me/mortalsoft
- **Check logs**: 
  - PHP: `logs/` directory
  - Node.js: Terminal output
  - MySQL: Laragon → Database → Open MySQL Shell → check error log

---

## Quick Reference: File Locations

| Item | Path |
|------|------|
| Casino Site | `C:\Users\benbrwa1\Documents\CAZ\CASINO-SITE\` |
| Database Schema | `database_schema.sql` (in casino root) |
| PHP Config | `core/sql.php` |
| Node Config | `server/config.js` |
| Web Root (Laragon) | `C:\laragon\www\` |
| MySQL (Laragon) | `C:\laragon\bin\mysql\` |
| Logs (Node) | `server/logs/` |

**Installation Complete! 🎉**
