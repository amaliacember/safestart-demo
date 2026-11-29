import { test, expect, type Page } from '@playwright/test';
import { BANNER, chooseLanguage, onScreen, screenshotter, startModule, watchForProblems } from './helpers';

/*
 * Module 2 (phone handover) in a real browser, in Dutch and English, on
 * phone and laptop. Screenshots go to docs/screenshots/handover/.
 */

// Texts as in lang/{nl,en}/handover.php.
const TEXT = {
    nl: {
        moves: 'Gaat mee', stays: 'Blijft achter', advise: 'Aanraden', dont: 'Niet aanraden',
        next: 'Volgende', back: 'Terug', toAccounts: 'Volgende: nieuwe accounts', toOldPhone: 'Volgende: de oude gsm',
        finish: 'Rond de overdracht af', recap: 'Bekijk het advies per onderdeel',
        copy: 'We kopiëren je foto\'s vandaag met een kabel',
        email: 'Maak een nieuw e-mailadres', pin: 'Kies een nieuwe pincode',
        outcome: 'Wat gaat mee naar de nieuwe gsm: .*zoals aangeraden',
    },
    en: {
        moves: 'Moves', stays: 'Stays behind', advise: 'Advise', dont: 'Don’t advise',
        next: 'Next', back: 'Back', toAccounts: 'Next: new accounts', toOldPhone: 'Next: the old phone',
        finish: 'Finish the handover', recap: 'See the advice per item',
        copy: 'We copy your photos from the old phone',
        email: 'Make a new email address', pin: 'Set a new screen lock PIN',
        outcome: 'What moves to the new phone: .*as advised',
    },
} as const;

// The advice, in screen order (config/safestart/handover.php).
const MOVES = ['moves', 'stays', 'moves', 'stays', 'moves', 'stays', 'moves', 'stays', 'stays'] as const;
const OLD_PHONE = ['advise', 'dont', 'advise', 'dont', 'advise', 'dont'] as const;

/** Picks an answer in each fieldset of the form, in order. */
async function answerAll(page: Page, labels: string[]) {
    const sets = page.locator('form fieldset');
    for (const [i, label] of labels.entries()) {
        await sets.nth(i).getByText(label, { exact: true }).click();
    }
}

for (const lang of ['nl', 'en'] as const) {
    test(`handover module in ${lang.toUpperCase()}`, async ({ page }, info) => {
        const t = TEXT[lang];
        const button = (name: string) => page.getByRole('button', { name, exact: true });
        const problems = await watchForProblems(page);
        const shot = screenshotter(page, 'handover', info.project.name, lang);

        await page.goto('/m/handover');
        await chooseLanguage(page, lang);
        await expect(page.getByText(BANNER[lang])).toBeVisible();
        await shot('intro');

        await startModule(page, lang, 'H1');
        await onScreen(page, 'move');
        await expect(page.getByRole('heading', { level: 1 })).toBeFocused();

        // Next without answers shows the errors.
        await button(t.next).click();
        await expect(page.locator('#error-moves-photos')).toBeVisible();
        await shot('move-error');

        // One item off the advice (contacts stay behind), then fix it after Back.
        await answerAll(page, MOVES.map((c, i) => (i === 2 ? t.stays : t[c])));
        // Every answer clears its error; wait for the last one before the screenshot.
        await expect(page.locator('.field-error')).toHaveCount(0);
        await shot('move');
        await button(t.next).click();
        await onScreen(page, 'worry');
        await page.getByText(t.recap).click();
        await shot('worry-recap');

        await button(t.back).click();
        await onScreen(page, 'move');
        await page.locator('form fieldset').nth(2).getByText(t.moves, { exact: true }).click();
        await button(t.next).click();
        await onScreen(page, 'worry');

        await page.getByText(t.copy).click();
        await shot('worry');
        await button(t.toAccounts).click();

        await onScreen(page, 'accounts');
        await page.getByText(t.email).click();
        await page.getByText(t.pin).click();
        await shot('accounts');
        await button(t.toOldPhone).click();

        await onScreen(page, 'old-phone');
        await answerAll(page, OLD_PHONE.map((c) => t[c]));
        await shot('old-phone');
        await button(t.finish).click();

        await onScreen(page, 'results');
        await expect(page.locator('#results-text')).toHaveValue(new RegExp(t.outcome));
        await shot('results');

        expect(problems, 'CSP violations or script errors').toEqual([]);
    });
}
