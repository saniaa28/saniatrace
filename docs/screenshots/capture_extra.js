import puppeteer from 'puppeteer-core';
import path from 'path';
import { fileURLToPath } from 'url';

const __filename = fileURLToPath(import.meta.url);
const __dirname = path.dirname(__filename);

const EDGE_PATH = 'C:\\Program Files (x86)\\Microsoft\\Edge\\Application\\msedge.exe';
const BASE_URL = 'http://127.0.0.1:8000';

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
    await page.type('input[name="email"]', 'admin@saniatrace.test');
    await page.type('input[name="password"]', 'password');
    await Promise.all([
        page.waitForNavigation({ waitUntil: 'networkidle2' }),
        page.click('button[type="submit"]')
    ]);

    await page.goto(`${BASE_URL}/shipments/1`, { waitUntil: 'networkidle2' });
    await new Promise(r => setTimeout(r, 2000));
    await page.screenshot({ path: path.join(__dirname, '06_shipment_detail_full.png'), fullPage: true });

    // 2. Customer Notifications & Scoped View
    await page.goto(`${BASE_URL}/login`, { waitUntil: 'networkidle2' });
    // logout first
    await page.goto(`${BASE_URL}`, { waitUntil: 'networkidle2' });
    const logoutPage = await browser.newPage();
    await logoutPage.goto(`${BASE_URL}/dashboard`);
    // submit logout form
    await logoutPage.evaluate(() => {
        const form = document.querySelector('form[action*="logout"]');
        if (form) form.submit();
    });
    await new Promise(r => setTimeout(r, 1000));

    // Login as Customer 2
    await logoutPage.goto(`${BASE_URL}/login`, { waitUntil: 'networkidle2' });
    await logoutPage.type('input[name="email"]', 'customer2@cargotrace.test');
    await logoutPage.type('input[name="password"]', 'password');
    await Promise.all([
        logoutPage.waitForNavigation({ waitUntil: 'networkidle2' }),
        logoutPage.click('button[type="submit"]')
    ]);

    await logoutPage.goto(`${BASE_URL}/notifications`, { waitUntil: 'networkidle2' });
    await logoutPage.screenshot({ path: path.join(__dirname, '11_customer_notifications.png'), fullPage: false });

    await browser.close();
    console.log('Additional screenshots captured!');
}

run().catch(err => {
    console.error(err);
    process.exit(1);
});
