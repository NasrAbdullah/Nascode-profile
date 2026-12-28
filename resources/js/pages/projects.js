
/**
 * NASCODE — Projects Page
 *
 * Category filtering and pagination are server-rendered.
 * This file is reserved for progressive enhancements.
 */

document.addEventListener('DOMContentLoaded', () => {
    const projectCards = document.querySelectorAll('.npg-project');

    projectCards.forEach((card, index) => {
        card.style.setProperty('--npg-order', index % 8);
    });
});
