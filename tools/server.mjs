/**
 * Node HTTP bridge for local development/testing without a native PHP.
 * Parses requests (incl. multipart), writes storage/gw/req.json, spawns
 * `php-wasm-cli tools/gw.php`, and relays status/headers/body.
 *
 *   node tools/server.mjs        # http://0.0.0.0:8080
 *   PORT=3000 node tools/server.mjs
 */
import http from 'node:http';
import { spawnSync } from 'node:child_process';
import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const ROOT = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..');
const PHP = process.env.PHP_BIN || '/tmp/phptest/node_modules/.bin/php-wasm-cli';
const GW = path.join(ROOT, 'tools', 'gw.php');
const GWDIR = path.join(ROOT, 'storage', 'gw');
const UPLOADS = path.join(GWDIR, 'uploads');
const PORT = process.env.PORT ? Number(process.env.PORT) : 8080;

fs.mkdirSync(UPLOADS, { recursive: true });

function parseCookies(header) {
    const out = {};
    if (!header) return out;
    for (const part of String(header).split(';')) {
        const i = part.indexOf('=');
        if (i > 0) out[part.slice(0, i).trim()] = decodeURIComponent(part.slice(i + 1).trim());
    }
    return out;
}

function sanitizeName(name) {
    return String(name).replace(/[^\w.\-]+/g, '_').slice(-80) || 'file';
}

/** Minimal but correct multipart/form-data parser. */
function parseMultipart(body, contentType) {
    const post = []; // list of [key, value] pairs (PHP-compatible)
    const files = {};
    const m = /boundary=(?:"([^"]+)"|([^;]+))/i.exec(contentType || '');
    if (!m) return { post, files };
    const boundary = Buffer.from('--' + (m[1] || m[2]).trim());

    let pos = body.indexOf(boundary);
    if (pos < 0) return { post, files };
    pos += boundary.length;

    while (pos < body.length) {
        // Skip CRLF after boundary (or "--" for final boundary)
        if (body[pos] === 0x2d && body[pos + 1] === 0x2d) break; // --
        if (body[pos] === 0x0d && body[pos + 1] === 0x0a) pos += 2;
        else if (body[pos] === 0x0a) pos += 1;

        const headerEnd = body.indexOf('\r\n\r\n', pos);
        if (headerEnd < 0) break;
        const rawHeaders = body.slice(pos, headerEnd).toString('utf8');
        const contentStart = headerEnd + 4;

        const next = body.indexOf(boundary, contentStart);
        if (next < 0) break;
        // content ends with CRLF before the boundary
        let contentEnd = next;
        if (body[contentEnd - 2] === 0x0d && body[contentEnd - 1] === 0x0a) contentEnd -= 2;
        const content = body.slice(contentStart, contentEnd);
        pos = next + boundary.length;

        const nameM = /name="([^"]*)"/i.exec(rawHeaders);
        if (!nameM) continue;
        let name = nameM[1];
        const fileM = /filename="([^"]*)"/i.exec(rawHeaders);

        if (fileM) {
            if (fileM[1] === '') continue; // empty file input
            const typeM = /content-type:\s*([^\r\n]+)/i.exec(rawHeaders);
            const tmp = path.join(UPLOADS, `up_${Date.now()}_${Math.random().toString(36).slice(2, 8)}_${sanitizeName(fileM[1])}`);
            fs.writeFileSync(tmp, content);
            let multi = false;
            if (name.endsWith('[]')) {
                multi = true;
                name = name.slice(0, -2);
            }
            if (!files[name]) files[name] = { multi, items: [] };
            files[name].items.push({
                name: fileM[1],
                type: (typeM ? typeM[1] : 'application/octet-stream').trim(),
                tmp_name: tmp,
                error: 0,
                size: content.length,
            });
        } else {
            post.push([name, content.toString('utf8')]);
        }
    }
    return { post, files };
}

const MIME = {
    '.css': 'text/css; charset=utf-8',
    '.js': 'application/javascript; charset=utf-8',
    '.mjs': 'application/javascript; charset=utf-8',
    '.svg': 'image/svg+xml',
    '.png': 'image/png',
    '.jpg': 'image/jpeg',
    '.jpeg': 'image/jpeg',
    '.webp': 'image/webp',
    '.gif': 'image/gif',
    '.ico': 'image/x-icon',
    '.woff2': 'font/woff2',
    '.woff': 'font/woff',
    '.ttf': 'font/ttf',
    '.txt': 'text/plain; charset=utf-8',
    '.xml': 'application/xml; charset=utf-8',
    '.json': 'application/json; charset=utf-8',
    '.webmanifest': 'application/manifest+json; charset=utf-8',
    '.pdf': 'application/pdf',
    '.mp4': 'video/mp4',
    '.webm': 'video/webm',
    '.mp3': 'audio/mpeg',
};

/** Serve real files (assets/, uploads/, webmanifest) directly — in production
 * Apache/LiteSpeed does this; the PHP front controller only handles routes. */
function tryServeStatic(req, res, pathname) {
    if (req.method !== 'GET' && req.method !== 'HEAD') return false;
    const isStatic =
        pathname.startsWith('/assets/') ||
        pathname.startsWith('/uploads/') ||
        pathname === '/site.webmanifest' ||
        pathname === '/favicon.ico';
    if (!isStatic) return false;
    const rel = pathname.replace(/^\/+/, '');
    const abs = path.resolve(ROOT, rel);
    if (!abs.startsWith(ROOT + path.sep) && abs !== ROOT) {
        res.writeHead(403); res.end('forbidden'); return true;
    }
    if (!fs.existsSync(abs) || !fs.statSync(abs).isFile()) {
        res.writeHead(404, { 'Content-Type': 'text/plain; charset=utf-8' });
        res.end('Not Found'); return true;
    }
    const ext = path.extname(abs).toLowerCase();
    res.writeHead(200, {
        'Content-Type': MIME[ext] || 'application/octet-stream',
        'Content-Length': fs.statSync(abs).size,
        'Cache-Control': 'public, max-age=3600',
    });
    res.end(req.method === 'HEAD' ? undefined : fs.readFileSync(abs));
    return true;
}

const server = http.createServer((req, res) => {
    const chunks = [];
    req.on('data', (c) => chunks.push(c));
    req.on('end', () => {
        try {
            const body = Buffer.concat(chunks);
            const u = new URL(req.url, 'http://localhost');
            if (tryServeStatic(req, res, u.pathname)) return;
            let post = [];
            let files = {};
            const ct = req.headers['content-type'] || '';
            if (req.method === 'POST' || req.method === 'PUT') {
                if (ct.includes('application/x-www-form-urlencoded')) {
                    post = [...new URLSearchParams(body.toString('utf8'))];
                } else if (ct.includes('multipart/form-data')) {
                    ({ post, files } = parseMultipart(body, ct));
                }
            }

            const reqObj = {
                method: req.method,
                uri: u.pathname + u.search,
                query: Object.fromEntries(u.searchParams),
                post,
                cookies: parseCookies(req.headers.cookie),
                files,
                host: req.headers.host || 'localhost',
                ip: req.socket.remoteAddress || '127.0.0.1',
                ua: req.headers['user-agent'] || '',
                accept: req.headers['accept'] || '',
                referer: req.headers.referer || req.headers.referrer || '',
                content_type: ct,
                https: false,
                body: body.length <= 8192 ? body.toString('utf8') : '',
            };
            fs.writeFileSync(path.join(GWDIR, 'req.json'), JSON.stringify(reqObj));

            const hdrFile = path.join(GWDIR, 'resp_headers.txt');
            try { fs.unlinkSync(hdrFile); } catch { /* fresh */ }

            const r = spawnSync(PHP, [GW], {
                // buffer (NOT utf8): responses include images — decoding
                // stdout as UTF-8 corrupts binary bodies.
                encoding: 'buffer',
                maxBuffer: 256 * 1024 * 1024,
                env: { ...process.env, RESP_HEADERS: hdrFile },
            });
            if (r.error) {
                res.writeHead(502, { 'Content-Type': 'text/plain; charset=utf-8' });
                res.end('gateway spawn error: ' + r.error.message);
                return;
            }

            let status = 200;
            const headers = { 'Content-Type': 'text/html; charset=utf-8' };
            if (fs.existsSync(hdrFile)) {
                const lines = fs.readFileSync(hdrFile, 'utf8').split('\n');
                status = parseInt(lines[0], 10) || 200;
                for (let i = 1; i < lines.length; i++) {
                    const li = lines[i].indexOf(':');
                    if (li > 0) headers[lines[i].slice(0, li).trim()] = lines[i].slice(li + 1).trim();
                }
            }
            if (headers['X-Session-Id']) {
                headers['Set-Cookie'] = `atefeh_session=${headers['X-Session-Id']}; Path=/; HttpOnly; SameSite=Lax`;
                delete headers['X-Session-Id'];
            }
            if (r.stderr && r.stderr.length) {
                console.error('[php-wasm]', r.stderr.toString('utf8').trim().slice(0, 3000));
            }
            res.writeHead(status, headers);
            res.end(r.stdout || Buffer.alloc(0));
        } catch (e) {
            res.writeHead(500, { 'Content-Type': 'text/plain; charset=utf-8' });
            res.end('gateway exception: ' + (e && e.message));
        }
    });
});

// Dual-stack: '::' with ipv6Only:false accepts both IPv6 (::1 / localhost)
// and IPv4 (0.0.0.0) connections — required for the preview proxy.
server.listen(PORT, '::', { ipv6Only: false }, () => {
    console.log(`PHP gateway listening on http://[::]:${PORT} (php-wasm via ${PHP})`);
});
