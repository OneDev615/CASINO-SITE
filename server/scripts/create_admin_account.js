const crypto = require('crypto');
const mysql = require('mysql2/promise');

const cfg = require('../config.js').config_site.database;

const USERNAME = process.env.ADMIN_USERNAME || 'admin';
const EMAIL = process.env.ADMIN_EMAIL || 'admin@casino-site.test';
const PASSWORD = process.env.ADMIN_PASSWORD || 'Admin#2026!';
const RANK = Number(process.env.ADMIN_RANK || 100); // 100 = Owner, 1 = Admin

const sha256 = (s) => crypto.createHash('sha256').update(String(s)).digest('hex');

async function main() {
  const conn = await mysql.createConnection({
    host: cfg.host,
    user: cfg.user,
    password: cfg.password,
    database: cfg.database
  });

  try {
    const [existing] = await conn.execute(
      'SELECT `userid` FROM `users` WHERE `username` = ? OR `email` = ? LIMIT 1',
      [USERNAME, EMAIL]
    );

    const now = Math.floor(Date.now() / 1000);
    const passHash = sha256(PASSWORD);
    const avatar =
      'http://casino-site.test:8080/template/img/avatar1.png';

    let userid;

    if (existing.length > 0) {
      userid = existing[0].userid;
      await conn.execute(
        'UPDATE `users` SET `password`=?, `verified`=1, `initialized`=1, `rank`=?, `name`=?, `avatar`=? WHERE `userid`=?',
        [passHash, RANK, USERNAME, avatar, userid]
      );
    } else {
      const [res] = await conn.execute(
        'INSERT INTO `users` (`username`,`email`,`password`,`name`,`avatar`,`verified`,`initialized`,`rank`,`time_create`) VALUES (?,?,?,?,?,1,1,?,?)',
        [USERNAME, EMAIL, passHash, USERNAME, avatar, RANK, now]
      );
      userid = res.insertId;
    }

    console.log(
      JSON.stringify(
        {
          status: 'ok',
          userid,
          username: USERNAME,
          email: EMAIL,
          password: PASSWORD,
          rank: RANK
        },
        null,
        2
      )
    );
  } finally {
    await conn.end();
  }
}

main().catch((e) => {
  console.error('create_admin_account failed:', e && e.message ? e.message : e);
  process.exit(1);
});

