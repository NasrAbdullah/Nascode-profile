
/**
 * NASCODE — Projects Page
 *
 * Category filtering and pagination are server-rendered.
 * This file is reserved for progressive enhancements.
 */

document.addEventListener('DOMContentLoaded', () => {
    const projectCards = document.querySelectorAll('.ncp-project-card');

    projectCards.forEach((card, index) => {
        card.style.setProperty('--ncp-card-index', index);
    });
});
