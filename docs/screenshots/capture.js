import puppeteer from 'puppeteer-core';
import path from 'path';
import { fileURLToPath } from 'url';

const __filename = fileURLToPath(import.meta.url);
const __dirname = path.dirname(__filename);

const EDGE_PATH = 'C:\\Program Files (x86)\\Microsoft\\Edge\\Application\\msedge.exe';
const BASE_URL = process.env.CAPTURE_BASE_URL || 'http://127.0.0.1:8000';

async function run() {
    console.log('Launching browser with Edge...');
    const browser = await puppeteer.launch({
        executablePath: EDGE_PATH,
        headless: true,
        defaultViewport: { width: 1440, height: 900, deviceScaleFactor: 1.5 },
        args: ['--no-sandbox', '--disable-setuid-sandbox', '--disable-dev-shm-usage']
    });

    const page = await browser.newPage();

    // 1. Landing Page
    console.log('1. Capturing Landing Page...');
    await page.goto(`${BASE_URL}`, { waitUntil: 'networkidle2' });
    await new Promise(r => setTimeout(r, 400));
    await page.screenshot({ path: path.join(__dirname, '01_landing_page.png'), fullPage: false });

    // 2. Public Tracking Search Result
    console.log('2. Capturing Public Tracking Result...');
    await page.goto(`${BASE_URL}/?tracking_number=CT-2026-0001`, { waitUntil: 'networkidle2' });
    await new Promise(r => setTimeout(r, 400));
    await page.screenshot({ path: path.join(__dirname, '02_public_tracking.png'), fullPage: false });

    // 3. Login Page (Dark Smoked Liquid Glass)
    console.log('3. Capturing Login Page...');
    await page.goto(`${BASE_URL}/login`, { waitUntil: 'networkidle2' });
    await new Promise(r => setTimeout(r, 400));
    await page.screenshot({ path: path.join(__dirname, '03_login_page.png'), fullPage: false });

    // Login as Admin (Promise.all 800ms collision + fetch login)
    console.log('Logging in as Admin...');
    await page.type('#stLoginForm input[name="email"]', 'admin@saniatrace.test');
    await page.type('#stLoginForm input[name="password"]', 'password');
    await Promise.all([
        page.waitForNavigation({ waitUntil: 'networkidle0' }),
        page.click('#stLoginForm button[type="submit"]')
    ]);

    // 4. Admin Dashboard
    console.log('4. Capturing Dashboard...');
    await new Promise(r => setTimeout(r, 1400));
    await page.screenshot({ path: path.join(__dirname, '04_dashboard.png'), fullPage: false });

    // 5. Shipments Index (with filter bar)
    console.log('5. Capturing Shipments Index...');
    await page.goto(`${BASE_URL}/shipments`, { waitUntil: 'networkidle2' });
    await page.screenshot({ path: path.join(__dirname, '05_shipments_index.png'), fullPage: false });

    // 6. Shipment Detail (with Leaflet Route Map & Weather)
    console.log('6. Capturing Shipment Detail with Map & Weather...');
    await page.goto(`${BASE_URL}/shipments/1`, { waitUntil: 'networkidle2' });
    await new Promise(r => setTimeout(r, 2000)); // wait for Leaflet tiles
    await page.screenshot({ path: path.join(__dirname, '06_shipment_detail.png'), fullPage: false });

    // 7. Global Fleet Map
    console.log('7. Capturing Global Fleet Map...');
    await page.goto(`${BASE_URL}/global-map`, { waitUntil: 'networkidle2' });
    await new Promise(r => setTimeout(r, 2500)); // wait for Leaflet tiles & fleet markers
    await page.screenshot({ path: path.join(__dirname, '07_global_fleet_map.png'), fullPage: false });

    // 8. Operational SLA Reports
    console.log('8. Capturing Reports...');
    await page.goto(`${BASE_URL}/reports`, { waitUntil: 'networkidle2' });
    await page.screenshot({ path: path.join(__dirname, '08_reports.png'), fullPage: false });

    // 9. User Management
    console.log('9. Capturing Users Management...');
    await page.goto(`${BASE_URL}/users`, { waitUntil: 'networkidle2' });
    await page.screenshot({ path: path.join(__dirname, '09_user_management.png'), fullPage: false });

    // 10. Notifications
    console.log('10. Capturing Notifications...');
    await page.goto(`${BASE_URL}/notifications`, { waitUntil: 'networkidle2' });
    await page.screenshot({ path: path.join(__dirname, '10_notifications.png'), fullPage: false });

    await browser.close();
    console.log('All screenshots captured successfully!');
}

run().catch(err => {
    console.error('Error during capture:', err);
    process.exit(1);
});
