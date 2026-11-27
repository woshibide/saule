import puppeteer from 'puppeteer';
import { resolve } from 'node:path';
import { pathToFileURL } from 'node:url';

const [source, destination] = process.argv.slice(2);
const browser = await puppeteer.launch({ args: ['--no-sandbox'] });
try {
  const page = await browser.newPage();
  await page.setViewport({ width: 1200, height: 630 });
  const url = source.startsWith('https://') ? source : pathToFileURL(resolve(source)).href;
  const response = await page.goto(url);
  if (!response?.ok()) throw new Error('Homepage unavailable');
  await page.waitForSelector('main.portfolio .introduction');
  await page.evaluate(() => document.fonts.ready);
  await page.screenshot({ path: destination });
} finally {
  await browser.close();
}
