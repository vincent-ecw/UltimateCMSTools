/** CSS slot width required to preserve both dimensions when fitting the source. */
export function requiredImageWidth(width, height, sourceWidth, sourceHeight, fit) {
    if (width <= 0 || height <= 0 || sourceWidth <= 0 || sourceHeight <= 0) {
        return Math.ceil(Math.max(0, width));
    }

    const widthForHeight = height * sourceWidth / sourceHeight;
    let fittedWidth = width;
    if (fit === 'cover' || fit === 'fill') {
        // Cover crops and fill stretches: both need enough source pixels in each direction.
        fittedWidth = Math.max(width, widthForHeight);
    } else if (fit === 'contain' || fit === 'scale-down') {
        // Only the visible image, not the empty space around it, needs source pixels.
        fittedWidth = Math.min(width, widthForHeight);
    }

    // Include the largest existing hover/active scaling (up to 10%).
    // The browser applies devicePixelRatio to this CSS-pixel width itself.
    return Math.ceil(fittedWidth * 1.1);
}
