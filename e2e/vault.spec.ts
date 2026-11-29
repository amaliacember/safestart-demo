import { test, expect } from '@playwright/test';
import { BANNER, chooseLanguage, onScreen, screenshotter, startModule, watchForProblems } from './helpers';

/*
 * Module 3, the evidence vault, in a real browser, in Dutch and English, on
 * phone and laptop. Screenshots go to docs/screenshots/vault/.
 */

// Texts as in lang/{nl,en}/vault.php.
const TEXT = {
    nl: {
        next: 'Volgende',
        toPackage: 'Maak het pakket',
        back: 'Terug',
        finish: 'Rond de module af',
        notes: ['Toont dat de afzender weet waar de cliënt was', 'Druk om te antwoorden of contact op te nemen', 'Betrekt iemand uit de omgeving van de cliënt'],
        package: 'Bewijspakket',
        saved: '3 van de 3 berichten bewaard',
    },
    en: {
        next: 'Next',
        toPackage: 'Make the package',
        back: 'Back',
        finish: 'Finish the module',
        notes: ['Shows the sender knows where the client was', 'Pressure to reply or make contact', 'Involves someone close to the client'],
        package: 'Evidence package',
        saved: '3 of 3 messages saved',
    },
} as const;

for (const lang of ['nl', 'en'] as const) {
    test(`evidence vault in ${lang.toUpperCase()}`, async ({ page }, info) => {
        const t = TEXT[lang];
        const button = (name: string) => page.getByRole('button', { name, exact: true });
        const problems = await watchForProblems(page);
        const shot = screenshotter(page, 'vault', info.project.name, lang);

        await page.goto('/m/vault');
        await chooseLanguage(page, lang);
        await expect(page.getByText(BANNER[lang])).toBeVisible();
        await shot('intro');

        await startModule(page, lang, 'V1');
        await onScreen(page, 'messages');
        await expect(page.getByRole('heading', { level: 1 })).toBeFocused();

        // Next without saving anything shows the error.
        await button(t.next).click();
        await expect(page.locator('#saved-error')).toBeVisible();
        await shot('messages-error');

        const boxes = page.getByRole('checkbox');
        await expect(boxes).toHaveCount(3);
        for (let i = 0; i < 3; i++) {
            await boxes.nth(i).check();
            await expect(boxes.nth(i)).toBeChecked();
        }
        await expect(page.locator('#saved-error')).toBeHidden();
        await shot('messages');

        await button(t.next).click();
        await onScreen(page, 'notes');

        // Every message needs a note.
        await button(t.toPackage).click();
        await expect(page.locator('#error-note-m1')).toBeVisible();
        await shot('notes-error');

        // Wait for each note's error to go (the server answered) before the
        // next click, so the shifting layout cannot swallow a click.
        await expect(page.locator('form fieldset')).toHaveCount(3);
        for (const [i, id] of (['m1', 'm2', 'm3'] as const).entries()) {
            await page.locator(`label:has(input[name="note-${id}"])`).getByText(t.notes[i], { exact: true }).click();
            await expect(page.locator(`#error-note-${id}`)).toBeHidden();
            await expect(page.locator(`input[name="note-${id}"]:checked`)).toHaveCount(1);
        }
        await shot('notes');

        await button(t.toPackage).click();
        await onScreen(page, 'package');
        await expect(page.getByRole('heading', { level: 1, name: t.package })).toBeVisible();
        await expect(page.locator('[data-hash]')).toHaveCount(3);
        for (const hash of await page.locator('[data-hash]').allTextContents()) {
            expect(hash.trim()).toMatch(/^[0-9a-f]{64}$/);
        }
        await shot('package');

        // One counted back click, then finish.
        await button(t.back).click();
        await onScreen(page, 'notes');
        await button(t.toPackage).click();
        await onScreen(page, 'package');
        await button(t.finish).click();

        await onScreen(page, 'results');
        await expect(page.locator('#results-text')).toHaveValue(new RegExp(t.saved));
        await shot('results');

        expect(problems, 'CSP violations or script errors').toEqual([]);
    });
}
