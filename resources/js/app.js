import './bootstrap';


import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

document.addEventListener("DOMContentLoaded", function () {
    const button = document.getElementById("button");
    const menu = document.getElementById("menu");
    const bars = document.getElementById("bars");
    const xmark = document.getElementById("xmark");

    button.addEventListener("click", function () {
        // メニューの開閉を切り替え
        menu.classList.toggle("active");

        // アイコンの切り替え
        bars.classList.toggle("hidden");
        xmark.classList.toggle("hidden");
    });
});

// TOPのスライド
const slideImagesSp = ["/src/topsp.jpg", "/src/topsp2.jpg", "/src/topsp3.jpg"];
const slideImagesPc = ["/src/top.jpg", "/src/top2.jpg", "/src/top3.jpg"];

let currentIndexSp = 0;
let currentIndexPc = 0;

const slideImageSp = document.getElementById("slideImageSp");
const slideImagePc = document.getElementById("slideImagePc");

function changeSlide(imageElement, imageList, isSp) {
    imageElement.style.opacity = 0; // フェードアウト

    setTimeout(() => {
        if (isSp) {
            currentIndexSp = (currentIndexSp + 1) % imageList.length; // スマホ用インデックス更新
            imageElement.src = imageList[currentIndexSp];
        } else {
            currentIndexPc = (currentIndexPc + 1) % imageList.length; // PC用インデックス更新
            imageElement.src = imageList[currentIndexPc];
        }
        imageElement.style.opacity = 1; // フェードイン
    }, 1000); // 1秒後に画像変更
}

// 5秒ごとに画像変更
setInterval(() => {
    changeSlide(slideImageSp, slideImagesSp, true);
    changeSlide(slideImagePc, slideImagesPc, false);
}, 5000);