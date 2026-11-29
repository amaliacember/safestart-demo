import { test, expect, type Page } from '@playwright/test';
import { BANNER, chooseLanguage, onScreen, screenshotter, startModule, watchForProblems } from './helpers';

/*
 * Module 5, phone donor and refurb partner, in Dutch and English: on phone
 * (390 px) and laptop (1280 px) through the projects, plus a medium screen
 * (768 px) run once. Screenshots go to docs/screenshots/donor/.
 */

// Button texts, as in lang/{nl,en}/donor.php.
const TEXT = {
    nl: { impact: 'Bekijk je impact', status: 'Bekijk de status van de partij', back: 'Terug', finish: 'Rond de module af', outcome: 'klaar' },
    en: { impact: 'See your impact', status: 'See the batch status', back: 'Back', finish: 'Finish the module', outcome: 'done' },
} as const;

async function runModule(page: Page, lang: 'nl' | 'en', size: string) {
    const t = TEXT[lang];
    const button = (name: string) => page.getByRole('button', { name, exact: true });
    const problems = await watchForProblems(page);
    const shot = screenshotter(page, 'donor', size, lang);

    await page.goto('/m/donor');
    await chooseLanguage(page, lang);
    await expect(page.getByText(BANNER[lang])).toBeVisible();
    await shot('intro');

    await startModule(page, lang, 'D1');
    await onScreen(page, 'how');
    await expect(page.getByRole('heading', { level: 1 })).toBeFocused();
    await expect(button(t.back)).toHaveCount(0);
    await shot('how');

    await button(t.impact).click();
    await onScreen(page, 'impact');
    await expect(page.getByText('DEMO-WC-031-07')).toBeVisible();
    await shot('impact');

    // One counted back click, then forward again.
    await button(t.back).click();
    await onScreen(page, 'how');
    await button(t.impact).click();
    await button(t.status).click();
    await onScreen(page, 'status');
    await expect(page.getByRole('heading', { name: 'VLG-2026-031' })).toBeVisible();
    await shot('status');

    await button(t.finish).click();
    await onScreen(page, 'results');
    await expect(page.locator('#results-text')).toHaveValue(new RegExp(t.outcome));
    await shot('results');

    // Nothing may stick out sideways at any size.
    expect(await page.evaluate(() => document.documentElement.scrollWidth <= window.innerWidth)).toBe(true);
    expect(problems, 'CSP violations or script errors').toEqual([]);
}

for (const lang of ['nl', 'en'] as const) {
    test(`donor module in ${lang.toUpperCase()}`, async ({ page }, info) => {
        await runModule(page, lang, info.project.name);
    });

    test(`donor module in ${lang.toUpperCase()} at 768 px`, async ({ page }, info) => {
        test.skip(info.project.name !== 'desktop', 'The medium size runs once, under the desktop project.');
        await page.setViewportSize({ width: 768, height: 1024 });
        await runModule(page, lang, 'tablet');
    });
}
