import './bootstrap';
import '../css/app.css';

import Alpine from 'alpinejs';

window.Alpine = Alpine;
Alpine.start();

document.addEventListener('DOMContentLoaded', () => {
    const button = document.getElementById('button');
    const menu = document.getElementById('menu');
    const bars = document.getElementById('bars');
    const xmark = document.getElementById('xmark');

    if (button && menu) {
        button.addEventListener('click', () => {
            const opened = menu.classList.toggle('active');
            button.setAttribute('aria-expanded', String(opened));
            bars?.classList.toggle('hidden', opened);
            xmark?.classList.toggle('hidden', !opened);
        });
    }

    const startSlideshow = (element, images) => {
        if (!element || images.length < 2) return;
        let index = 0;
        window.setInterval(() => {
            element.style.opacity = '0';
            window.setTimeout(() => {
                index = (index + 1) % images.length;
                element.src = images[index];
                element.style.opacity = '1';
            }, 1000);
        }, 5000);
    };

    startSlideshow(document.getElementById('slideImageSp'), [
        '/src/topsp.jpg', '/src/topsp2.jpg', '/src/topsp3.jpg'
    ]);
    startSlideshow(document.getElementById('slideImagePc'), [
        '/src/top.jpg', '/src/top2.jpg', '/src/top3.jpg'
    ]);
});
