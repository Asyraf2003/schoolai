// Strict playback start-offset guard so media behaves as if starting at `startTime`.
export function startOffset(video) {
    const value = Number(video?.dataset?.startTime);
    return Number.isFinite(value) && value > 0 ? value : 0;
}

export function canSeekToOffset(video, offset) {
    return offset > 0 && (!Number.isFinite(video.duration) || video.duration > offset);
}

export function isBeforeOffset(video, offset) {
    return canSeekToOffset(video, offset)
        && (video.readyState < 1 || video.seeking || (Number(video.currentTime) || 0) < offset - 0.25);
}

export function seekToOffset(video, offset) {
    if (!canSeekToOffset(video, offset)) return false;
    try { video.currentTime = offset; return true; } catch { return false; }
}

export function shouldWrapOffset(video, offset, singleSlide) {
    if (!canSeekToOffset(video, offset) || video.seeking) return false;
    const now = Number(video.currentTime) || 0;
    const nearEnd = singleSlide && Number.isFinite(video.duration)
        && video.duration > offset + 0.5 && now >= video.duration - 0.2;
    return now < offset - 0.25 || nearEnd;
}
