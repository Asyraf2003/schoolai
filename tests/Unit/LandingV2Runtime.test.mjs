import test from 'node:test';
import assert from 'node:assert/strict';
import { createHeaderState } from '../../resources/js/sections/header-state.js';
import { createHeroState } from '../../resources/js/sections/hero-state.js';
import { heroAudioVolumeForRect, stepVolume } from '../../resources/js/sections/hero-audio.js';
import { isInteractiveClickTarget } from '../../resources/js/sections/click-sound.js';

test('Header resets panels at viewport changes and keeps open/focused navigation visible', () => {
    const header = createHeaderState(() => {});
    header.send({ type: 'mobile' });
    assert.equal(header.snapshot().mobileOpen, true);
    header.send({ type: 'viewport', desktop: true });
    assert.equal(header.snapshot().mobileOpen, false);
    header.send({ type: 'scroll', y: 400, outsideHero: true });
    assert.equal(header.snapshot().concealed, true);
    header.send({ type: 'panel', id: 'education', open: true });
    header.send({ type: 'scroll', y: 500, outsideHero: true });
    assert.equal(header.snapshot().concealed, false);
    header.send({ type: 'panel', id: 'gallery', open: true });
    header.send({ type: 'panel', id: 'education', open: false });
    assert.equal(header.snapshot().panel, 'gallery');
    header.send({ type: 'dismiss' });
    header.send({ type: 'scroll', y: 600, outsideHero: true, focused: true });
    assert.equal(header.snapshot().concealed, false);
});

test('Hero wraps manual navigation but never auto-advances in reduced motion', () => {
    let rendered;
    const hero = createHeroState({ count: 3, reduced: true, render: value => { rendered = value; } });
    hero.send({ type: 'advance' });
    assert.equal(rendered.index, 0);
    assert.equal(rendered.canPlay, false);
    hero.send({ type: 'step', delta: -1 });
    assert.equal(rendered.index, 2);
    hero.send({ type: 'audio' });
    assert.equal(rendered.canPlay, true);
    assert.equal(rendered.canAdvance, false);
    hero.send({ type: 'environment', values: { visible: false } });
    assert.equal(rendered.canPlay, false);
    hero.send({ type: 'audio-blocked' });
    assert.equal(rendered.audio, false);
});

test('Hero keeps playing for focus but stops offscreen and suspended without losing user pause', () => {
    let rendered;
    const hero = createHeroState({ count: 2, render: value => { rendered = value; } });
    hero.send({ type: 'environment', values: { focused: true } });
    assert.equal(rendered.canPlay, true);
    assert.equal(rendered.canAdvance, false);
    hero.send({ type: 'environment', values: { focused: false } });
    for (const values of [{ inViewport: false }, { inViewport: true, suspended: true }]) {
        hero.send({ type: 'environment', values });
        hero.send({ type: 'advance' });
        assert.equal(rendered.index, 0);
        assert.equal(rendered.canPlay, false);
    }
    hero.send({ type: 'environment', values: { suspended: false } });
    hero.send({ type: 'advance' });
    assert.equal(rendered.index, 1);
    hero.send({ type: 'pause' });
    hero.send({ type: 'environment', values: { visible: true } });
    assert.equal(rendered.canPlay, false);
});


test('Header uses scroll hysteresis without hiding over the Hero', () => {
    const header = createHeaderState(() => {});
    header.send({ type: 'viewport', desktop: true });
    header.send({ type: 'scroll', y: 48, outsideHero: false });
    assert.equal(header.snapshot().scrolled, false);
    header.send({ type: 'scroll', y: 49, outsideHero: false });
    assert.equal(header.snapshot().scrolled, true);
    assert.equal(header.snapshot().concealed, false);
    header.send({ type: 'scroll', y: 30, outsideHero: false });
    assert.equal(header.snapshot().scrolled, true);
    header.send({ type: 'scroll', y: 24, outsideHero: false });
    assert.equal(header.snapshot().scrolled, false);
});

test('Hero keeps audio active across landing page while pausing on tab hide, modal video, or mute offscreen', () => {
    let rendered;
    const hero = createHeroState({ count: 2, render: value => { rendered = value; } });
    hero.send({ type: 'audio' });
    assert.equal(rendered.audio, true);
    assert.equal(rendered.canPlay, true);

    hero.send({ type: 'environment', values: { inViewport: false } });
    assert.equal(rendered.canPlay, true);
    assert.equal(rendered.canAdvance, false);

    hero.send({ type: 'environment', values: { modalMedia: true } });
    assert.equal(rendered.canPlay, false);
    hero.send({ type: 'environment', values: { modalMedia: false } });
    assert.equal(rendered.canPlay, true);

    hero.send({ type: 'environment', values: { visible: false } });
    assert.equal(rendered.canPlay, false);
    hero.send({ type: 'environment', values: { visible: true } });
    assert.equal(rendered.canPlay, true);

    hero.send({ type: 'audio' });
    assert.equal(rendered.audio, false);
    assert.equal(rendered.canPlay, false);
});

test('Hero audio smoothly ducks from 100% to 50% across the Hero-to-About scroll transition', () => {
    assert.equal(heroAudioVolumeForRect({ top: 0, height: 900 }, { top: 900 }), 1);
    assert.equal(heroAudioVolumeForRect({ top: -36, height: 900 }, { top: 864 }), 0.98);
    assert.equal(heroAudioVolumeForRect({ top: -72, height: 900 }, { top: 828 }), 0.96);
    assert.equal(heroAudioVolumeForRect({ top: -450, height: 900 }, { top: 450 }), 0.75);
    assert.equal(heroAudioVolumeForRect({ top: -900, height: 900 }, { top: 0 }), 0.5);
    assert.equal(heroAudioVolumeForRect({ top: -2400, height: 900 }, { top: -1500 }), 0.5);

    let level = 1;
    const sequence = [level];
    while (level > 0.5) {
        level = stepVolume(level, 0.5);
        sequence.push(level);
    }
    assert.deepEqual(sequence.slice(0, 4), [1, 0.98, 0.96, 0.94]);
    assert.equal(sequence.at(-1), 0.5);
    assert.equal(sequence.length, 26);
    assert.equal(stepVolume(0.5, 1), 0.52);
});

test('Click sound targets only enabled interactive controls', () => {
    const enabledButton = { disabled: false, getAttribute: () => null };
    const disabledButton = { disabled: true, getAttribute: () => null };
    const ariaDisabledLink = { disabled: false, getAttribute: name => (name === 'aria-disabled' ? 'true' : null) };

    assert.equal(isInteractiveClickTarget({ closest: () => enabledButton }), true);
    assert.equal(isInteractiveClickTarget({ closest: () => disabledButton }), false);
    assert.equal(isInteractiveClickTarget({ closest: () => ariaDisabledLink }), false);
    assert.equal(isInteractiveClickTarget({ closest: () => null }), false);
    assert.equal(isInteractiveClickTarget(null), false);
});
