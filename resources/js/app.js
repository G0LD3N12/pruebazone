import './bootstrap';

import Alpine from 'alpinejs';
import { createIcons, icons } from 'lucide';

window.Alpine = Alpine;

Alpine.start();

/**
 * Lucide icons: rasterizar todos los <i data-lucide="..."> a SVG inline
 * stroke-width 1.5 para look refinado FenixZone-leaning.
 */
const renderIcons = () => createIcons({
    icons,
    attrs: { 'stroke-width': 1.5 },
});

document.addEventListener('DOMContentLoaded', renderIcons);
document.addEventListener('alpine:initialized', renderIcons);
// Re-render tras cambios de Alpine (modales, tabs)
document.addEventListener('alpine:morphed', renderIcons);
window.renderIcons = renderIcons;
