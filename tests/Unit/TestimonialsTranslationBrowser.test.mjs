import test from 'node:test';
import assert from 'node:assert/strict';
import { enabled, engines, session, locale } from './ProgramBrowserSupport.mjs';

for (const engine of engines) test(`Testimonials translate inline until refresh in ${engine}`, { skip: !enabled }, async () => {
    const runtime = await session(engine, { hasTouch: true, isMobile: true, reducedMotion: 'reduce', viewport: { width: 390, height: 844 } });
    const { page } = runtime;
    const first = page.locator('[data-testimonial-card]').first();
    const quote = first.locator('[data-testimonial-quote]');
    const translate = first.locator('[data-testimonial-translate]');

    try {
        for (const [language, action, label] of [['en', 'keyboard', 'Translate'], ['ar', 'touch', 'ترجمة']]) {
            await locale(page, language);
            const original = await quote.textContent();
            const translated = await translate.getAttribute('data-testimonial-translate');
            assert.equal(original, 'TK AL-Mustaqbal bentuk budaya baca di kalangan siswa');
            assert.notEqual(translated, original);
            assert.equal(await quote.getAttribute('dir'), 'ltr');
            assert.equal(await translate.textContent(), label);
            await translate.scrollIntoViewIfNeeded();
            assert.ok(await translate.evaluate(button => {
                const quote = button.previousElementSibling;
                const text = quote.getBoundingClientRect();
                const control = button.getBoundingClientRect();
                const hit = document.elementFromPoint(control.x + control.width / 2, control.y + control.height / 2);

                return getComputedStyle(quote.firstElementChild).textOverflow === 'ellipsis'
                    && control.left >= text.right && control.left - text.right < 6
                    && control.top < text.bottom && control.bottom > text.top && button.contains(hit);
            }));

            const url = page.url();
            if (action === 'keyboard') await translate.press('Enter');
            else await translate.tap();

            assert.equal(page.url(), url);
            assert.equal(await quote.textContent(), translated);
            assert.equal(await quote.getAttribute('dir'), language === 'ar' ? 'rtl' : 'ltr');
            assert.equal(await translate.isVisible(), false);
            assert.ok(await quote.evaluate(element => element === document.activeElement));
            assert.equal(await page.locator(`[data-testimonial-quote][lang="${language}"]`).count(), 1);
            assert.equal(await first.locator('[data-testimonial-link]').count(), 1);

            await page.reload({ waitUntil: 'domcontentloaded' });
            await translate.waitFor({ state: 'visible' });
            assert.equal(await quote.textContent(), original);
        }
        assert.deepEqual(runtime.errors, []);
    } finally { await runtime.close(); }
});
