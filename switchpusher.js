require('dotenv').config();
const mariadb = require('mariadb');

const pool = mariadb.createPool({
    host: process.env.DBHOST,
    user: process.env.DBUSER,
    password: process.env.DBPASS,
    database: process.env.DBNAME,
    connectionLimit: 10
});

async function getPKInfo(pkid, conn) {
    try {
        const rows = await conn.query("SELECT * FROM feeds WHERE pkid=?", [pkid]);
        return rows;
    } catch (err) {
        throw err;
    } finally {
        if (conn) conn.release();
    }
}

async function getPKIDList(conn) {
    try {
        const rows = await conn.query("SELECT pkid FROM feeds");
        return rows;
    } catch (err) {
        throw err;
    } finally {
        if (conn) conn.release();
    }
}

async function setNewFronter(lastFronterID, pkid, conn) {
    try {
        await conn.query("UPDATE feeds SET last_fronter_id=? WHERE pkid=?", [lastFronterID, pkid]);
        return true;
    } catch (err) {
        throw err;
    } finally {
        if (conn) conn.release();
    }
}

async function cycle() {
    let conn;
    try {
        conn = await pool.getConnection();
        const list = await getPKIDList(conn);
        for (const pkObj of list) {
            // db call
            const info = await getPKInfo(pkObj['pkid'], conn);
            let currentFronter = await fetch(`https://api.pluralkit.me/v2/systems/${info[0]['pkid']}/fronters`).then((response) => response.json());
            if (currentFronter['code'] === 30004) {
                // fronters not public
                return;
            }
            const currentFronterID = currentFronter['members'][0]['id'];
            if (info['last_fronter_id'] !== currentFronterID) {
                const currentFronterName = currentFronter['members'][0]['name'];
                const pkSysObj = await fetch(`https://api.pluralkit.me/v2/systems/${info[0]['pkid']}`).then((response) => response.json());
                const url = info[0]['subscribe_url'];
                const title = `${pkSysObj['name']} ${pkSysObj['tag']}`;
                fetch(url, {
                    method: 'POST',
                    body: `${title}\n${currentFronterName} switched in!`
                });
                setNewFronter(currentFronterID, info[0]['pkid'], conn);
            } else {
                return;
            }
        }
    } catch (err) {
        throw err;
    } finally {
        if (conn) conn.release();
    }
}

setInterval(async () => {
    await cycle();
}, 30000);