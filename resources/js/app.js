import './bootstrap';

import Alpine from 'alpinejs';
import Chart from 'chart.js/auto';
import AOS from 'aos';
import 'aos/dist/aos.css';
import Sortable from 'sortablejs';

window.Alpine = Alpine;
window.Chart = Chart;
window.AOS = AOS;
window.Sortable = Sortable;

window.openFilePreview = function(url, title = 'Pratinjau Dokumen', subtitle = '', mime = '') {
    window.dispatchEvent(new CustomEvent('open-file-preview', {
        detail: { url, title, subtitle, mime }
    }));
};

Alpine.start();

document.addEventListener('DOMContentLoaded', () => {
    AOS.init({
        duration: 750,
        easing: 'ease-out-cubic',
        once: true,
        mirror: false,
        offset: 60,
    });
});

window.addEventListener('load', () => {
    AOS.refresh();
});
