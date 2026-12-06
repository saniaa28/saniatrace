import puppeteer from 'puppeteer-core';
import path from 'path';
import { fileURLToPath } from 'url';

const __filename = fileURLToPath(import.meta.url);
const __dirname = path.dirname(__filename);

const EDGE_PATH = 'C:\\Program Files (x86)\\Microsoft\\Edge\\Application\\msedge.exe';
const BASE_URL = process.env.CAPTURE_BASE_URL || 'http://127.0.0.1:8000';

async function run() {
    const browser = await puppeteer.launch({
        executablePath: EDGE_PATH,
        headless: true,
        defaultViewport: { width: 1440, height: 900, deviceScaleFactor: 1.5 },
        args: ['--no-sandbox', '--disable-setuid-sandbox', '--disable-dev-shm-usage']
    });

    const page = await browser.newPage();

    // 1. Full Page Shipment Detail (showing timeline, items, and exception logging)
    await page.goto(`${BASE_URL}/login`, { waitUntil: 'networkidle2' });
    await page.type('#stLoginForm input[name="email"]', 'admin@saniatrace.test');
    await page.type('#stLoginForm input[name="password"]', 'password');
    await Promise.all([
        page.waitForNavigation({ waitUntil: 'networkidle0' }),
        page.click('#stLoginForm button[type="submit"]')
    ]);

    await page.goto(`${BASE_URL}/shipments/1`, { waitUntil: 'networkidle2' });
    await new Promise(r => setTimeout(r, 2000));
    await page.screenshot({ path: path.join(__dirname, '06_shipment_detail_full.png'), fullPage: true });

    // 2. Customer Notifications & Scoped View (fresh isolated incognito/page context)
    const customerCtx = await browser.createBrowserContext();
    const customerPage = await customerCtx.newPage();
    await customerPage.setViewport({ width: 1440, height: 900, deviceScaleFactor: 1.5 });
    await customerPage.goto(`${BASE_URL}/login`, { waitUntil: 'networkidle2' });
    await customerPage.type('#stLoginForm input[name="email"]', 'customer2@saniatrace.test');
    await customerPage.type('#stLoginForm input[name="password"]', 'password');
    await Promise.all([
        customerPage.waitForNavigation({ waitUntil: 'networkidle0' }),
        customerPage.click('#stLoginForm button[type="submit"]')
    ]);

    await customerPage.goto(`${BASE_URL}/notifications`, { waitUntil: 'networkidle2' });
    await new Promise(r => setTimeout(r, 500));
    await customerPage.screenshot({ path: path.join(__dirname, '11_customer_notifications.png'), fullPage: false });

    await browser.close();
    console.log('Additional screenshots captured!');
}

run().catch(err => {
    console.error(err);
    process.exit(1);
});
