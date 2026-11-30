import { test, expect } from '@playwright/test';
import { BANNER, chooseLanguage, onScreen, screenshotter, startModule, watchForProblems } from './helpers';

const TEXT = {
    nl: {
        toCalculator: 'Naar de kostenraming',
        cases: 'Dossiers per jaar',
        share: 'Dossiers die een gsm-pakket nodig hebben (%)',
        calculate: 'Bereken de kosten',
        toPilot: 'Verder naar het pilootproject',
        back: 'Terug',
        request: 'Vraag een pilootproject aan (demo)',
        confirmed: 'Er is niets verstuurd.',
        finish: 'Bekijk de resultaten',
        annual: '€ 3.550',
        perClient: '€ 236,67',
        copy: 'Kopieer resultaten',
        copied: 'Gekopieerd',
        close: 'Sluit de sessie',
        result: '15 dossiers bij 30%, 5 pakketten, € 3.550 per jaar',
    },
    en: {
        toCalculator: 'Go to cost calculator',
        cases: 'Cases per year',
        share: 'Cases needing a phone package (%)',
        calculate: 'Calculate estimate',
        toPilot: 'Continue to pilot',
        back: 'Back',
        request: 'Request a pilot (demo)',
        confirmed: 'Nothing was sent.',
        finish: 'See results',
        annual: '€3,550',
        perClient: '€236.67',
        copy: 'Copy results',
        copied: 'Copied',
        close: 'Close the session',
        result: '15 cases at 30%, 5 packages, €3,550 per year',
    },
} as const;

for (const lang of ['nl', 'en'] as const) {
    test(`organisation module in ${lang.toUpperCase()}`, async ({ page }, info) => {
        const t = TEXT[lang];
        const button = (name: string) => page.getByRole('button', { name, exact: true });
        const problems = await watchForProblems(page);
        const shot = screenshotter(page, 'organisation', info.project.name, lang);

        await page.goto('/m/organisation');
        await chooseLanguage(page, lang);
        await expect(page.getByText(BANNER[lang])).toBeVisible();
        await shot('intro');

        await startModule(page, lang, 'O4');
        await onScreen(page, 'subscription');
        await expect(page.getByRole('heading', { level: 1 })).toBeFocused();
        await expect(page.getByText(/Team Linde/)).toBeVisible();
        await shot('subscription');

        await button(t.toCalculator).click();
        await onScreen(page, 'calculator');
        await expect(page.getByRole('heading', { level: 1 })).toBeFocused();
        await shot('calculator');

        await button(t.calculate).click();
        const cases = page.getByLabel(t.cases, { exact: true });
        const share = page.getByLabel(t.share, { exact: true });
        await expect(cases).toHaveAttribute('aria-invalid', 'true');
        await expect(share).toHaveAttribute('aria-invalid', 'true');
        await shot('calculator-errors');

        await cases.fill('15');
        await share.fill('30');
        await button(t.calculate).click();
        await expect(page.getByText(t.annual, { exact: true })).toBeVisible();
        await expect(page.getByText(t.perClient, { exact: true })).toBeVisible();
        await shot('calculator-estimate');

        await button(t.toPilot).click();
        await onScreen(page, 'pilot');
        await expect(page.getByRole('heading', { level: 1 })).toBeFocused();
        await shot('pilot');

        await button(t.back).click();
        await onScreen(page, 'calculator');
        await expect(page.getByText(t.annual, { exact: true })).toBeVisible();
        await button(t.toPilot).click();
        await button(t.request).click();
        await expect(page.getByText(t.confirmed, { exact: false })).toBeVisible();
        await shot('pilot-confirmed');

        await button(t.finish).click();
        await onScreen(page, 'results');
        const copiedText = page.locator('#results-text');
        await expect.poll(() => copiedText.inputValue()).toContain(t.result);
        await page.context().grantPermissions(['clipboard-read', 'clipboard-write'], {
            origin: new URL(page.url()).origin,
        });
        await button(t.copy).click();
        await expect(page.getByText(t.copied, { exact: false })).toBeVisible();
        await expect.poll(() => page.evaluate(() => navigator.clipboard.readText())).toContain(t.result);

        const download = await page.request.get('/results/download');
        expect(download.ok()).toBe(true);
        const { modules } = await download.json();
        expect(modules[0].tasks[1].details).toMatchObject({
            cases: 15, package_share: 30, packages: 5, annual_cost_eur: 3550, cost_per_client_cents: 23667,
        });
        expect(modules[0].tasks[2]).toMatchObject({ outcome: 'pilot_found', back_clicks: 1 });
        await shot('results');
        await button(t.close).click();
        await onScreen(page, 'start');

        expect(problems, 'CSP violations or script errors').toEqual([]);
    });
}
