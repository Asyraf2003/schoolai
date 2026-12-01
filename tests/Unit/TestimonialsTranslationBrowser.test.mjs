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
            assert.equal(await quote.evaluate(element => element === document.activeElement), action === 'keyboard');
            assert.equal(await page.locator(`[data-testimonial-quote][lang="${language}"]`).count(), 1);
            assert.equal(await first.locator('[data-testimonial-link]').count(), 1);

            await page.reload({ waitUntil: 'domcontentloaded' });
            await translate.waitFor({ state: 'visible' });
            assert.equal(await quote.textContent(), original);
        }
        assert.deepEqual(runtime.errors, []);
    } finally { await runtime.close(); }
});

for (const engine of engines) for (const [width, hasTouch, mode] of [
    [1440, false, 'loop'], [390, true, 'rotation'], [1024, true, 'loop'],
]) test(
    `Testimonials resume after pointer translation in ${engine} (${mode}, ${width}px)`,
    { skip: !enabled }, async () => {
        const mobile = mode === 'rotation';
        const runtime = await session(engine, { hasTouch, isMobile: hasTouch, viewport: { width, height: 900 } });
        const { page } = runtime;
        const wall = page.locator('[data-testimonials-wall]');
        const row = page.locator('[data-testimonials-row]').first();
        const track = row.locator('[data-testimonials-track]');
        const activeCards = () => wall.evaluate(board => [...board.querySelectorAll('[data-testimonial-card]')]
            .flatMap((card, index) => !card.hidden && !card.inert ? [index] : []));
        try {
            for (const language of ['en', 'ar']) {
                await locale(page, language);
                await wall.evaluate(board => scrollTo(0, scrollY + board.getBoundingClientRect().top - 196));
                await page.waitForFunction(mode => document.querySelector('[data-testimonials-wall]').dataset.testimonialsMode === mode,
                    mode);
                let translate;
                if (mobile) {
                    await page.waitForFunction(() => !document.querySelector('[data-testimonial-pending]'));
                    const index = await wall.locator('[data-testimonial-card]').evaluateAll(cards => cards.findIndex(card => !card.hidden && !card.inert && !!card.querySelector('[data-testimonial-translate]')?.getClientRects().length));
                    assert.ok(index >= 0);
                    translate = wall.locator('[data-testimonial-card]').nth(index).locator('[data-testimonial-translate]');
                } else {
                    await row.focus();
                    const index = await row.locator('[data-testimonial-card]').evaluateAll(cards => cards.findIndex(card => {
                        const box = card.getBoundingClientRect();
                        const rail = card.closest('[data-testimonials-row]').getBoundingClientRect();
                        return box.left >= rail.left && box.right <= rail.right;
                    }));
                    assert.ok(index >= 0);
                    translate = row.locator('[data-testimonial-card]').nth(index).locator('[data-testimonial-translate]');
                }
                const translated = await translate.getAttribute('data-testimonial-translate');
                await translate.focus();
                const quote = translate.locator('..').locator('[data-testimonial-quote]');
                if (hasTouch) await translate.tap();
                else await translate.click();
                assert.equal(await quote.textContent(), translated);
                assert.equal(await quote.getAttribute('dir'), language === 'ar' ? 'rtl' : 'ltr');
                assert.ok(await quote.evaluate(element => {
                    const paragraph = element.firstElementChild;
                    const card = element.closest('[data-testimonial-card]');
                    return paragraph.scrollHeight <= paragraph.clientHeight + 1
                        && paragraph.getBoundingClientRect().bottom <= card.getBoundingClientRect().bottom + 1;
                }));
                assert.equal(await translate.isVisible(), false);
                assert.equal(await wall.evaluate(board => board.matches(':focus-within')), false);
                if (mobile) {
                    const before = await activeCards();
                    await page.waitForFunction(previous => {
                        const cards = [...document.querySelectorAll('[data-testimonial-card]')];
                        return cards.some((card, index) => !card.hidden && !card.inert && !previous.includes(index));
                    }, before, { timeout: 12000 });
                } else {
                    if (!hasTouch) await page.mouse.move(0, 0);
                    const before = await track.evaluate(element => element.style.transform);
                    await page.waitForFunction(previous => document.querySelector('[data-testimonials-track]').style.transform !== previous,
                        before, { timeout: 5000 });
                }
            }
            assert.deepEqual(runtime.errors, []);
        } finally { await runtime.close(); }
    },
);
