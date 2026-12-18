import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;
Alpine.start();

document.addEventListener('DOMContentLoaded', () => {
    // メニューがあるページだけで初期化する
    const button = document.getElementById('button');
    const menu = document.getElementById('menu');
    const bars = document.getElementById('bars');
    const xmark = document.getElementById('xmark');

    if (button && menu) {
        button.addEventListener('click', () => {
            const isOpen = menu.classList.toggle('active');
            button.setAttribute('aria-expanded', String(isOpen));
            bars?.classList.toggle('hidden', isOpen);
            xmark?.classList.toggle('hidden', !isOpen);
        });
    }

    // トップページのスライド画像がある場合だけ動かす
    const slideImageSp = document.getElementById('slideImageSp');
    const slideImagePc = document.getElementById('slideImagePc');

    const slideImagesSp = ['/src/topsp.jpg', '/src/topsp2.jpg', '/src/topsp3.jpg'];
    const slideImagesPc = ['/src/top.jpg', '/src/top2.jpg', '/src/top3.jpg'];

    function startSlideshow(imageElement, imageList) {
        if (!imageElement || imageList.length < 2) return;

        let currentIndex = 0;
        window.setInterval(() => {
            imageElement.style.opacity = '0';
            window.setTimeout(() => {
                currentIndex = (currentIndex + 1) % imageList.length;
                imageElement.src = imageList[currentIndex];
                imageElement.style.opacity = '1';
            }, 1000);
        }, 5000);
    }

    startSlideshow(slideImageSp, slideImagesSp);
    startSlideshow(slideImagePc, slideImagesPc);
});
