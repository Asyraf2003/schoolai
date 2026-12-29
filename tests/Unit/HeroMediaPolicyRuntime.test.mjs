import test from 'node:test';
import assert from 'node:assert/strict';
import { createHeroMedia } from '../../resources/js/sections/hero-media.js';

test('Hero focus and overlay renders never replay or pause unchanged media policy', () => {
    const source = Object.assign(new EventTarget(), { dataset: { src: '/opening.mp4' } });
    let loads = 0;
    let plays = 0;
    let pauses = 0;
    const video = Object.assign(new EventTarget(), {
        dataset: {}, paused: true, readyState: 4,
        querySelectorAll: () => [source],
        load() { loads++; },
        play() { plays++; this.paused = false; return Promise.resolve(); },
        pause() { pauses++; this.paused = true; },
    });
    let mutedWrites = 0;
    let loopWrites = 0;
    let muted = true;
    let loop = false;
    Object.defineProperties(video, {
        muted: { get: () => muted, set: value => { muted = value; mutedWrites++; } },
        loop: { get: () => loop, set: value => { loop = value; loopWrites++; } },
    });
    const slide = { dataset: {}, querySelector: () => video };
    const media = createHeroMedia([slide], { onEnded() {}, onAudioBlocked() {}, onFailure() {} });
    const policy = { index: 0, audio: false, canPlay: true };

    media.sync(policy);
    for (let index = 0; index < 10; index++) media.sync({ ...policy, focused: index % 2 === 0 });
    assert.equal(plays, 1);
    assert.equal(pauses, 0);
    media.sync({ ...policy, canPlay: false });
    assert.equal(pauses, 1);
    media.sync(policy);
    assert.equal(plays, 2);
    video.paused = true;
    media.sync(policy);
    assert.equal(plays, 3);
    assert.equal(loads, 1);
    assert.equal(source.src, '/opening.mp4');
    assert.equal(mutedWrites, 0);
    assert.equal(loopWrites, 1);
    media.dispose();
});

test('Hero video strictly blocks playback until seeked to 10s and wraps back to 10s before loop end', () => {
    const source = Object.assign(new EventTarget(), { dataset: { src: '/opening.mp4' } });
    let plays = 0;
    let endedCallbackCalls = 0;
    let currentTime = 0;
    const video = Object.assign(new EventTarget(), {
        dataset: { startTime: '10' },
        paused: true,
        readyState: 0,
        seeking: false,
        duration: 42,
        muted: true,
        loop: false,
        querySelectorAll: () => [source],
        load() {},
        play() { plays++; this.paused = false; return Promise.resolve(); },
        pause() { this.paused = true; },
    });
    Object.defineProperty(video, 'currentTime', {
        get: () => currentTime,
        set: value => { currentTime = value; video.seeking = true; },
    });
    const slide = { dataset: {}, querySelector: () => video };
    const media = createHeroMedia([slide], {
        onEnded() { endedCallbackCalls++; },
        onAudioBlocked() {},
        onFailure() {},
    });

    // Initial sync with readyState=0 must hydrate with #t=10 and NOT play at t=0.
    media.sync({ index: 0, audio: true, canPlay: true });
    assert.equal(source.src, '/opening.mp4#t=10');
    assert.equal(video.loop, true);
    assert.equal(plays, 0);
    assert.equal(video.muted, true);

    // Metadata arrives -> seeks to 10s while still paused & muted until seeked completes.
    video.readyState = 4;
    video.dispatchEvent(new Event('loadedmetadata'));
    assert.equal(video.currentTime, 10);
    assert.equal(plays, 0);
    assert.equal(video.muted, true);

    // Once seeked completes at 10s, unmutes and starts playing from 10s.
    video.seeking = false;
    video.dispatchEvent(new Event('seeked'));
    assert.equal(plays, 1);
    assert.equal(video.muted, false);
    assert.equal(slide.dataset.playing, 'true');

    // Near end of video wraps immediately back to 10s before native loop touches 0s.
    currentTime = 41.9;
    video.seeking = false;
    video.dispatchEvent(new Event('timeupdate'));
    assert.equal(video.currentTime, 10);

    // Ended fallback also wraps to 10s and resumes playback.
    currentTime = 42;
    video.seeking = false;
    video.dispatchEvent(new Event('ended'));
    assert.equal(video.currentTime, 10);
    assert.equal(plays, 2);
    assert.equal(endedCallbackCalls, 0);

    media.dispose();
});
