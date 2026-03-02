const { pool } = require('./db');
const fs = require('fs');
const path = require('path');

async function ensureSchema() {
  const file = path.join(__dirname, 'schema.sql');
  // Datei lesen
  let sql = fs.readFileSync(file, 'utf8');
  // BOM/unsichtbare Zeichen am Anfang sicher entfernen
  sql = sql.replace(/^\uFEFF/, '').trim();
  // Mehrere Statements sind ok; hier nur eins
  if (!sql) throw new Error('schema.sql ist leer');
  await pool.query(sql);
}

module.exports = { ensureSchema };
