// Genera las capturas de docs/capturas con un Chromium/Edge headless vía
// Chrome DevTools Protocol (Node >= 22: WebSocket nativo, sin dependencias).
//
// Requisitos: stack levantado (docker compose up), front compilado
// (cd frontend && npm run build), migrate + seed.
// Uso: node docs/capturas/capturar.mjs [--base http://localhost:8088] [--browser "ruta\msedge.exe"]
// Las credenciales del panel salen de ADMIN_EMAIL / ADMIN_PASSWORD del .env (solo desarrollo).
import { spawn } from 'node:child_process';
import { existsSync, mkdtempSync, readFileSync, rmSync, writeFileSync } from 'node:fs';
import { tmpdir } from 'node:os';
import { dirname, join } from 'node:path';
import { fileURLToPath } from 'node:url';

const here = dirname(fileURLToPath(import.meta.url));
const root = join(here, '..', '..');
const arg = (name, fallback) => {
  const i = process.argv.indexOf(`--${name}`);
  return i > -1 ? process.argv[i + 1] : fallback;
};
const BASE = arg('base', 'http://localhost:8088');
const BROWSER =
  arg('browser') ??
  [
    'C:/Program Files (x86)/Microsoft/Edge/Application/msedge.exe',
    'C:/Program Files/Google/Chrome/Application/chrome.exe',
    '/usr/bin/chromium',
    '/usr/bin/google-chrome',
  ].find((p) => existsSync(p));
if (!BROWSER) throw new Error('No se encontró Edge/Chrome; usa --browser');

const env = Object.fromEntries(
  readFileSync(join(root, '.env'), 'utf8')
    .split(/\r?\n/)
    .filter((l) => l.includes('=') && !l.trim().startsWith('#'))
    .map((l) => [l.slice(0, l.indexOf('=')).trim(), l.slice(l.indexOf('=') + 1).trim().replace(/^["']|["']$/g, '')]),
);

const DESKTOP = { width: 1280, height: 800, mobile: false };
const MOBILE = { width: 390, height: 844, mobile: true };

/** [fichero, ruta, viewport, requiere sesión, selector al que desplazarse] */
const SHOTS = [
  ['inicio.png', '/', DESKTOP],
  ['inicio-movil.png', '/', MOBILE],
  ['noticias-listado.png', '/noticias', DESKTOP],
  ['noticia-detalle.png', null, DESKTOP], // se resuelve con la primera noticia publicada
  ['ensenanzas-eso.png', '/ensenanzas/eso', DESKTOP],
  ['ensenanzas-fp.png', '/ensenanzas/fp', DESKTOP],
  ['ciclo-administracion-finanzas.png', '/ensenanzas/administracion-finanzas', DESKTOP],
  ['programas.png', '/programas', DESKTOP, false, 'main section[aria-labelledby^="programas-"]'],
  ['ensenanzas-fp-basica.png', '/ensenanzas/fp-basica-informatica-comunicaciones', DESKTOP],
  ['programa-detalle.png', '/programas/erasmus-plus', DESKTOP],
  ['familias-documentos.png', '/familias/documentos', DESKTOP],
  ['familias-equipos-docentes.png', '/familias/equipos-docentes', DESKTOP],
  ['familias-rincon-de-pensar.png', '/familias/rincon-de-pensar', DESKTOP],
  ['historia.png', '/organizacion/historia', DESKTOP, false, 'main figure'],
  ['quienes-somos-instalaciones.png', '/organizacion/quienes-somos', DESKTOP, false, 'main section[aria-labelledby^="galeria"]'],
  ['inicio-sellos.png', '/', DESKTOP, false, '#sellos'],
  ['secretaria-cita-previa.png', '/secretaria/cita-previa', DESKTOP],
  ['secretaria-formulario.png', '/secretaria/cita-previa', DESKTOP, false, 'main form'],
  ['secretaria-cita-previa-movil.png', '/secretaria/cita-previa', MOBILE],
  ['contacto.png', '/contacto', DESKTOP],
  ['panel-login.png', '/admin/login', DESKTOP],
  ['panel-noticias.png', '/admin/noticias', DESKTOP, true],
  ['panel-programas.png', '/admin/programas', DESKTOP, true],
  ['panel-documentos.png', '/admin/documentos', DESKTOP, true],
  ['panel-solicitudes.png', '/admin/solicitudes', DESKTOP, true],
];

const sleep = (ms) => new Promise((r) => setTimeout(r, ms));
const profile = mkdtempSync(join(tmpdir(), 'iesweb-capturas-'));
const port = 9300 + Math.floor(Math.random() * 500);
const browser = spawn(BROWSER, [
  '--headless=new',
  `--remote-debugging-port=${port}`,
  `--user-data-dir=${profile}`,
  '--no-first-run',
  '--hide-scrollbars',
  '--force-prefers-reduced-motion',
  'about:blank',
]);

async function cdpTarget() {
  for (let i = 0; i < 50; i++) {
    try {
      const list = await (await fetch(`http://127.0.0.1:${port}/json/list`)).json();
      const page = list.find((t) => t.type === 'page');
      if (page) return page.webSocketDebuggerUrl;
    } catch {
      /* el navegador aún arranca */
    }
    await sleep(200);
  }
  throw new Error('El navegador no expuso DevTools');
}

const ws = new WebSocket(await cdpTarget());
await new Promise((r) => ws.addEventListener('open', r, { once: true }));
let seq = 0;
const pending = new Map();
ws.addEventListener('message', (e) => {
  const msg = JSON.parse(e.data);
  if (msg.id && pending.has(msg.id)) {
    pending.get(msg.id)(msg);
    pending.delete(msg.id);
  }
});
const send = (method, params = {}) =>
  new Promise((resolve, reject) => {
    const id = ++seq;
    pending.set(id, (msg) => (msg.error ? reject(new Error(`${method}: ${msg.error.message}`)) : resolve(msg.result)));
    ws.send(JSON.stringify({ id, method, params }));
  });
const evaluate = async (expression) =>
  (await send('Runtime.evaluate', { expression, awaitPromise: true, returnByValue: true })).result.value;

async function goto(path, viewport) {
  await send('Emulation.setDeviceMetricsOverride', {
    width: viewport.width,
    height: viewport.height,
    deviceScaleFactor: 1,
    mobile: viewport.mobile,
  });
  await send('Page.navigate', { url: BASE + path });
  // SPA: esperar a que haya h1 y no quede ningún indicador de carga
  for (let i = 0; i < 60; i++) {
    await sleep(250);
    const ready = await evaluate(
      `document.readyState === 'complete' && !!document.querySelector('h1') && !document.querySelector('[aria-busy="true"]')`,
    ).catch(() => false);
    if (ready) break;
  }
  await sleep(700); // animaciones de entrada y fuentes
}

async function login() {
  await goto('/admin/login', DESKTOP);
  const res = await evaluate(`(async () => {
    const t = await (await fetch('/api/v1/admin/csrf', { credentials: 'same-origin' })).json();
    const r = await fetch('/api/v1/admin/login', {
      method: 'POST', credentials: 'same-origin',
      headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': t.csrf_token },
      body: JSON.stringify(${JSON.stringify({ email: env.ADMIN_EMAIL, password: env.ADMIN_PASSWORD })}),
    });
    return r.status;
  })()`);
  if (res !== 200) throw new Error(`Login del panel falló (${res})`);
}

try {
  await send('Page.enable');
  await send('Runtime.enable');
  let logged = false;
  for (const [file, rawPath, viewport, auth, scrollTo] of SHOTS) {
    let path = rawPath;
    if (path === null) {
      const slug = await (await fetch(`${BASE}/api/v1/noticias?limit=1&sort=publicado_en&direction=desc`)).json();
      path = `/noticias/${slug.data[0].slug}`;
    }
    if (auth && !logged) {
      await login();
      logged = true;
    }
    await goto(path, viewport);
    if (scrollTo) {
      await evaluate(`document.querySelector(${JSON.stringify(scrollTo)})?.scrollIntoView({ block: 'start' }); window.scrollBy(0, -90);`);
      await sleep(600);
    }
    const { data } = await send('Page.captureScreenshot', { format: 'png', captureBeyondViewport: false });
    writeFileSync(join(here, file), Buffer.from(data, 'base64'));
    console.log(`✓ ${file}  (${path}, ${viewport.width}×${viewport.height})`);
  }
} finally {
  ws.close();
  browser.kill();
  await sleep(500);
  rmSync(profile, { recursive: true, force: true });
}
