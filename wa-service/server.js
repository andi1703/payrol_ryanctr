/**
 * WA Service - Payrol Ryan Catering
 * Mengirim pesan + PDF slip gaji via WhatsApp Web (whatsapp-web.js)
 *
 * Cara pakai:
 *   1. cd wa-service
 *   2. npm install
 *   3. node server.js
 *   4. Buka browser: http://localhost:3001 untuk scan QR
 *   5. Setelah connected, PHP bisa POST ke /send
 */

const express    = require('express');
const { Client, LocalAuth, MessageMedia } = require('whatsapp-web.js');
const qrcode     = require('qrcode');
const fs         = require('fs');
const path       = require('path');

const app  = express();
const PORT = 3001;

app.use(express.json());
app.use(express.urlencoded({ extended: true }));

// ── State ─────────────────────────────────────────────────────────────────────
let qrDataURL    = null;
let clientStatus = 'initializing'; // initializing | qr | ready | disconnected
let waClient     = null;

// ── WhatsApp Client ───────────────────────────────────────────────────────────
waClient = new Client({
    authStrategy: new LocalAuth({ dataPath: path.join(__dirname, 'wa-session') }),
    puppeteer: {
        headless: true,
        args: [
            '--no-sandbox',
            '--disable-setuid-sandbox',
            '--disable-dev-shm-usage',
            '--disable-gpu'
        ]
    }
});

waClient.on('qr', async (qr) => {
    clientStatus = 'qr';
    qrDataURL    = await qrcode.toDataURL(qr);
    console.log('[WA] QR Code siap. Buka http://localhost:' + PORT + ' untuk scan.');
});

waClient.on('authenticated', () => {
    console.log('[WA] Authenticated!');
});

waClient.on('ready', () => {
    clientStatus = 'ready';
    qrDataURL    = null;
    console.log('[WA] WhatsApp siap digunakan!');
});

waClient.on('disconnected', (reason) => {
    clientStatus = 'disconnected';
    console.log('[WA] Disconnected:', reason);
    // Auto-reinitialize setelah 5 detik
    setTimeout(() => {
        clientStatus = 'initializing';
        waClient.initialize();
    }, 5000);
});

waClient.initialize();

// ── Helper: format nomor WA ───────────────────────────────────────────────────
function formatNumber(phone) {
    let n = String(phone).replace(/\D/g, '');
    if (n.startsWith('0')) n = '62' + n.slice(1);
    if (!n.startsWith('62')) n = '62' + n;
    return n + '@c.us';
}

// ── Routes ────────────────────────────────────────────────────────────────────

// Halaman status + QR code
app.get('/', (req, res) => {
    if (clientStatus === 'ready') {
        return res.send(`<!DOCTYPE html><html><head><meta charset="UTF-8">
<title>WA Service</title>
<style>body{font-family:Arial;display:flex;align-items:center;justify-content:center;height:100vh;margin:0;background:#e8f5e9;}
.box{text-align:center;background:#fff;border-radius:16px;padding:40px;box-shadow:0 4px 20px rgba(0,0,0,.1);}
.ok{font-size:60px;}h2{color:#25d366;}</style></head>
<body><div class="box"><div class="ok">✅</div><h2>WhatsApp Terhubung!</h2>
<p style="color:#555;">Service siap menerima request kirim pesan.</p>
<a href="/logout" onclick="return confirm('Yakin logout WhatsApp?')" style="display:inline-block;margin-top:16px;padding:8px 24px;background:#e53935;color:#fff;border-radius:8px;text-decoration:none;font-size:14px;">🔓 Ganti Akun / Logout</a>
</div></body></html>`);
    }
    if (clientStatus === 'qr' && qrDataURL) {
        return res.send(`<!DOCTYPE html><html><head><meta charset="UTF-8">
<title>WA Service - Scan QR</title>
<style>body{font-family:Arial;display:flex;align-items:center;justify-content:center;height:100vh;margin:0;background:#e8f5e9;}
.box{text-align:center;background:#fff;border-radius:16px;padding:32px;box-shadow:0 4px 20px rgba(0,0,0,.1);}
img{border:4px solid #25d366;border-radius:8px;}
h2{color:#128c7e;}p{color:#555;font-size:14px;}</style>
<meta http-equiv="refresh" content="30"></head>
<body><div class="box"><h2>📱 Scan QR Code WhatsApp</h2>
<p>Buka WhatsApp di HP → Perangkat Tertaut → Tambahkan Perangkat</p>
<img src="${qrDataURL}" alt="QR Code" width="260">
<p style="margin-top:16px;color:#888;font-size:12px;">Halaman refresh otomatis setiap 30 detik</p>
</div></body></html>`);
    }
    return res.send(`<!DOCTYPE html><html><head><meta charset="UTF-8"><title>WA Service</title>
<meta http-equiv="refresh" content="3">
<style>body{font-family:Arial;display:flex;align-items:center;justify-content:center;height:100vh;margin:0;background:#fff8e1;}
.box{text-align:center;background:#fff;border-radius:16px;padding:40px;box-shadow:0 4px 20px rgba(0,0,0,.1);}</style></head>
<body><div class="box"><h2>⏳ Menginisialisasi...</h2><p>Status: <b>${clientStatus}</b></p>
<p style="color:#888;font-size:12px;">Halaman refresh otomatis...</p></div></body></html>`);
});

// Status API
app.get('/status', (req, res) => {
    res.json({
        status   : clientStatus,
        is_ready : clientStatus === 'ready',
        qr       : qrDataURL
    });
});

// Kirim pesan (+ lampiran PDF opsional)
// POST /send
// Body: { phone, message, pdf_path? }
app.post('/send', async (req, res) => {
    if (clientStatus !== 'ready') {
        return res.json({ success: false, error: 'WhatsApp belum terhubung. Status: ' + clientStatus });
    }

    const { phone, message, pdf_path } = req.body;

    if (!phone || !message) {
        return res.json({ success: false, error: 'phone dan message wajib diisi' });
    }

    const chatId = formatNumber(phone);

    try {
        if (pdf_path && fs.existsSync(pdf_path)) {
            // Kirim PDF sebagai lampiran + caption teks
            const media = MessageMedia.fromFilePath(pdf_path);
            media.filename = path.basename(pdf_path);
            await waClient.sendMessage(chatId, media, { caption: message });
        } else {
            // Kirim teks saja
            await waClient.sendMessage(chatId, message);
        }
        console.log('[WA] Sent to', phone);
        res.json({ success: true });
    } catch (err) {
        console.error('[WA] Error send:', err.message);
        res.json({ success: false, error: err.message });
    }
});

// Bulk send: POST /send-bulk
// Body: { items: [{phone, message, pdf_path?}, ...] }
app.post('/send-bulk', async (req, res) => {
    if (clientStatus !== 'ready') {
        return res.json({ success: false, error: 'WhatsApp belum terhubung.' });
    }
    const items = req.body.items;
    if (!Array.isArray(items) || items.length === 0) {
        return res.json({ success: false, error: 'items array kosong' });
    }

    const results = [];
    for (const item of items) {
        const chatId = formatNumber(item.phone);
        try {
            if (item.pdf_path && fs.existsSync(item.pdf_path)) {
                const media = MessageMedia.fromFilePath(item.pdf_path);
                media.filename = path.basename(item.pdf_path);
                await waClient.sendMessage(chatId, media, { caption: item.message });
            } else {
                await waClient.sendMessage(chatId, item.message);
            }
            results.push({ phone: item.phone, success: true });
            console.log('[WA] Bulk sent to', item.phone);
            // Delay 2 detik antar pesan agar tidak kena rate limit
            await new Promise(r => setTimeout(r, 2000));
        } catch (err) {
            results.push({ phone: item.phone, success: false, error: err.message });
            console.error('[WA] Bulk error', item.phone, err.message);
        }
    }
    res.json({ success: true, results });
});

// Logout + hapus session
app.get('/logout', async (req, res) => {
    try {
        await waClient.logout();
    } catch (e) {
        console.log('[WA] logout error (ignored):', e.message);
    }
    // Hapus folder session agar QR muncul lagi
    const sessionDir = path.join(__dirname, 'wa-session');
    if (fs.existsSync(sessionDir)) {
        fs.rmSync(sessionDir, { recursive: true, force: true });
        console.log('[WA] Session folder deleted');
    }
    clientStatus = 'initializing';
    setTimeout(() => waClient.initialize(), 1000);
    res.send(`<!DOCTYPE html><html><head><meta charset="UTF-8"><title>Logout</title>
<meta http-equiv="refresh" content="5;url=/">
<style>body{font-family:Arial;display:flex;align-items:center;justify-content:center;height:100vh;margin:0;background:#fff8e1;}
.box{text-align:center;background:#fff;border-radius:16px;padding:40px;box-shadow:0 4px 20px rgba(0,0,0,.1);}</style></head>
<body><div class="box"><div style="font-size:50px">🔓</div><h2 style="color:#e53935">Logout Berhasil</h2>
<p>Session dihapus. Mengarahkan ke halaman QR scan...</p>
<p style="color:#888;font-size:12px">Redirect otomatis dalam 5 detik. Atau <a href="/">klik di sini</a>.</p></div></body></html>`);
});

// ── Start Server ──────────────────────────────────────────────────────────────
app.listen(PORT, '127.0.0.1', () => {
    console.log('===========================================');
    console.log('  WA Service berjalan di port ' + PORT);
    console.log('  Buka: http://localhost:' + PORT);
    console.log('===========================================');
});
