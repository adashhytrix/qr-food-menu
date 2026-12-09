import { chromium } from 'playwright';
import fs from 'node:fs/promises';

const baseUrl = process.env.APP_URL || 'http://127.0.0.1:8000';
const outputDir = 'public/demo-videos';
const videoDir = 'demo-video-recording';

await fs.mkdir(outputDir, { recursive: true });
await fs.mkdir(videoDir, { recursive: true });

const browser = await chromium.launch({ headless: true });

async function pause(page, milliseconds = 900) {
    await page.waitForTimeout(milliseconds);
}

async function openAndWait(page, url) {
    await page.goto(url, { waitUntil: 'networkidle' });
    await pause(page, 700);
}

const ownerContext = await browser.newContext({
    viewport: { width: 1440, height: 900 },
    recordVideo: {
        dir: videoDir,
        size: { width: 1440, height: 900 },
    },
});

const ownerPage = await ownerContext.newPage();

await openAndWait(ownerPage, `${baseUrl}/restaurant/login`);
await ownerPage.fill('input[name="email"]', 'owner@example.com');
await ownerPage.fill('input[name="password"]', 'Owner@123');
await pause(ownerPage, 500);
await ownerPage.click('button[type="submit"], button:has-text("Login")');
await ownerPage.waitForURL(/\/admin\/dashboard/, { timeout: 15000 });
await pause(ownerPage, 1800);

await openAndWait(ownerPage, `${baseUrl}/admin/categories`);
await openAndWait(ownerPage, `${baseUrl}/admin/products`);
await openAndWait(ownerPage, `${baseUrl}/admin/staff`);
await openAndWait(ownerPage, `${baseUrl}/admin/tables`);
const tablePageHtml = await ownerPage.content();
const tableTokenMatch = tablePageHtml.match(/\/menu\/demo-restaurant\/table\/([a-z0-9]+)/i);

if (!tableTokenMatch) {
    throw new Error('Could not find a demo table QR token.');
}

const tableToken = tableTokenMatch[1];

await openAndWait(ownerPage, `${baseUrl}/menu/demo-restaurant`);
await pause(ownerPage, 800);

const customerPage = await ownerContext.newPage();

await openAndWait(customerPage, `${baseUrl}/menu/demo-restaurant/table/${tableToken}`);
await customerPage.getByRole('button', { name: '+ Add', exact: true }).first().click();
await pause(customerPage, 900);
await openAndWait(customerPage, `${baseUrl}/menu/demo-restaurant/table/${tableToken}/cart`);

await customerPage.fill('input[name="customer_name"]', 'Client Demo');
await customerPage.fill('input[name="customer_phone"]', '9000000000');
await pause(customerPage, 700);
await customerPage.click('button:has-text("Place Order")');
await customerPage.waitForURL(/\/menu\/demo-restaurant\/order-success\//, { timeout: 15000 });
await pause(customerPage, 2200);

const staffPage = await ownerContext.newPage();
await openAndWait(staffPage, `${baseUrl}/staff/login`);
await staffPage.fill('input[name="email"]', 'manager@example.com');
await staffPage.fill('input[name="password"]', 'Staff@123');
await pause(staffPage, 500);
await staffPage.click('button:has-text("Login")');
await staffPage.waitForURL(/\/staff\/dashboard/, { timeout: 15000 });
await openAndWait(staffPage, `${baseUrl}/staff/waiter`);
await ownerContext.close();
await browser.close();

const recordingFiles = (await fs.readdir(videoDir))
    .filter((name) => name.endsWith('.webm'))
    .sort();

if (recordingFiles.length === 0) {
    throw new Error('No Playwright recording was created.');
}

await fs.rename(`${videoDir}/${recordingFiles[0]}`, `${outputDir}/client-demo.webm`);

await fs.rm(videoDir, { recursive: true, force: true });

console.log(`Created client demo video: ${outputDir}/client-demo.webm`);
