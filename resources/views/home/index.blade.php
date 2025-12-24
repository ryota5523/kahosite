@extends('layouts/top')
@section('content')
<div class="">
    <nav class="lg:w-1/2 justify-between flex mx-auto">
        <!-- メニューボタン -->
        <button id="button" type="button" class="fixed right-6 z-30 top-3 md:hidden">
            <svg id="bars" xmlns="http://www.w3.org/2000/svg" height="40px" viewBox="0 -960 960 960" width="40px" fill="#434343"><path d="M120-240v-66.67h720V-240H120Zm0-206.67v-66.66h720v66.66H120Zm0-206.66V-720h720v66.67H120Z"/></svg>
            <svg id="xmark" class="hidden" xmlns="http://www.w3.org/2000/svg" height="40px" viewBox="0 -960 960 960" width="40px" fill="#434343"><path d="m251.33-204.67-46.66-46.66L433.33-480 204.67-708.67l46.66-46.66L480-526.67l228.67-228.66 46.66 46.66L526.67-480l228.66 228.67-46.66 46.66L480-433.33 251.33-204.67Z"/></svg>
        </button>
        
        <!-- メニューリスト -->
        <ul id="menu" class="fixed top-0 left-0 z-20 w-full h-full bg-opacity-90 bg-white text-gray-600 font-Marcellus
        flex items-center justify-center text-xl transition-all ease-linear">
            <div class="text-center space-y-4">
                <li><a href="{{ url('/profile') }}" class="block p-3">PROFILE</a></li>
                <li><a href="{{ url('/blog') }}" class="block p-3">BLOG</a></li>
                <li><a href="{{ url('/news') }}" class="block p-3">NEWS</a></li>
                <li><a href="{{ url('/about') }}" class="block p-3">ABOUT</a></li>
                <li><a href="{{ url('https://store.plusmember.jp/hinatazaka46/products/list.php?name=%E8%97%A4%E5%B6%8C')}}" target="_blank" class="block p-3">SHOP</a></li>
            </div>
        </ul>
    </nav>
    
</div>
<div class="w-screen md:hidden relative">
    <div class="relative w-full h-screen overflow-hidden">
        <img id="slideImageSp" src="/src/topsp.jpg" alt="" class="absolute w-full h-full object-cover opacity-100 transition-opacity duration-1000">
    </div>

    <!-- sp -->
    <h1 class="absolute bottom-10 right-5 z-10 space-x-3 text-4xl tracking-widest text-blue-400 font-Zen">
        藤嶌 果歩
        <span class="block font-Marcellus text-xs">KAHORIN FANSITE</span>
    </h1>
    <h2 class="absolute bottom-28 left-0 text-blue-400/70 text-7xl opacity-70 font-Lobster -rotate-12 text-center">Kaho Fujishima</h2>
</div>

<!-- PC用スライドショー -->
<div class="w-screen hidden md:flex relative">
    <div class="relative w-full h-screen overflow-hidden">
        <img id="slideImagePc" src="/src/top.jpg" alt="" class="absolute w-full h-full object-cover opacity-100 transition-opacity duration-1000">
    </div>

    <!-- テキスト -->
    <h1 class="absolute bottom-1/2 left-20 z-10 space-x-3 text-5xl tracking-widest text-blue-400">
        藤嶌  果歩
        <span class="block font-Marcellus text-lg">KAHORIN FANSITE</span>
    </h1>
    <h2 class="absolute bottom-36 left-7 text-blue-400/70 text-9xl opacity-70 font-Lobster -rotate-12 text-center">Kaho Fujishima</h2>

</div>
<style>
    /* 画像のフェードイン・フェードアウト */
    img {
        width: 100%;
        height: 100vh;
        object-fit: cover;
        transition: opacity 1s ease-in-out;
    }
</style>

<div class="md:justify-around mt-4 mx-auto lg:w-1/2">
    <div class="pt-3">
        <nav class="">
            <h1 class="inline-block relative text-xl md:text-5xl font-Marcellus tracking-widest before:absolute before:left-0 before:top-1/2 before:w-8 before:h-[2px] before:bg-black before:content-['']">
                <span class="pl-10 md:pt-6">
                    About
                </span> 
            </h1>
        </nav>
        <div class="text-sm md:text-2xl mx-10">日向坂46四期生の藤嶌果歩ちゃんを応援する非公式ファンサイトです。</div>
    </div>

    <!-- 運用方針 -->
    <div class="pt-3">
        <nav class="pt-4">
            <h1 class="inline-block relative text-xl md:text-5xl tracking-widest before:absolute before:left-0 before:top-1/2 before:w-8 before:h-[2px] before:bg-black before:content-['']">
                <span class="pl-10">
                    運用方針
                </span> 
            </h1>
        </nav>
        <div class="text-sm mx-10 md:text-2xl md:pt-6">
            <p>当サイトは、藤嶌果歩ちゃんのファンが集まり、応援の気持ちを共有するために運営されています。</p>
            <p>サイト内で使用する画像や動画等は、全て非公式なものであり、本人または事務所とは関係ありません。</p>
            <p>個人情報やプライバシーに関する配慮を大切にし、他のファンの方々と共にポジティブな交流を目指します。</p>
            <p>何か問題が発生した場合は、お問い合わせページからご連絡ください。</p>
            <a href="{{asset('/about')}}" class="md:ml-auto">
                <h2 class="text-xl border-b-2 inline-block pt-6">VIEW ALL</h2>
            </a>
        </div>
    </div>
    <div class="pt-4">
        <nav>
            <h1 class="inline-block relative text-xl  md:text-5xl font-Marcellus tracking-widest before:absolute before:left-0 before:top-1/2 before:w-8 before:h-[2px] before:bg-black before:content-['']">
                <span class="pl-10">
                    PROFILE
                </span> 
            </h1>
        </nav>
    </div>
    <div class="max-w pt-4 pr-8">
        <img src="https://cdn.hinatazaka46.com/images/14/e39/7a5d6767ae33af1a7319529c461b5/1000_1000_102400.jpg" class="h-5/6" alt="">
    </div>
    <div class="mt-8 ml-10 lg:my-auto">
        <div class="profile md:pt-6">
            <div class="text-2xl md:text-5xl mb-1">
                <h1 class="tracking-wide">
                    藤嶌 果歩
                    <span class="text-sm font-thin">/ふじしま かほ</span>
                </h1>
            </div>
        </div>
        <table class="text-left text-gray-700 mt-4 table-auto leading-relaxed text-sm">
            <tbody>
                <tr>
                    <td class="">生年月日:2006年8月7日</td>
                </tr>
                <tr>
                    <td class="">星座:しし座</td>
                </tr>
                <tr>
                    <td class="">身長:160.4cm</td>
                </tr>
                <tr>
                    <td class="">出身地:北海道</td>
                </tr>
                <tr>
                    <td class="">血液型:不明</td>
                </tr>
                <tr>
                    <td class="">ペンライトカラー:サクラピンク×ブルー</td>
                </tr>
            </tbody>
        </table>
        <a href="{{asset('/profile')}}" class="">
            <h2 class="text-xl border-b-2 inline-block pt-6 md:text-right">VIEW ALL</h2>
        </a>
    </div>
    <div class="pt-10">
        <nav>
            <h1 class="inline-block relative text-xl md:text-5xl font-Marcellus tracking-widest before:absolute before:left-0 before:top-1/2 before:w-8 before:h-[2px] before:bg-black before:content-['']">
                <span class="pl-10">
                    NEWS
                </span> 
            </h1>
        </nav>
        {{-- 仮 --}}
        <ul class="pt-4 px-10 text-sm text-stone-800">
            <li class="">
                <a href="https://www.hinatazaka46.com/s/official/news/detail/M02399?ima=0000"><time class="c-news__date">2025.03.28</time>
                <div class=" text-yellow-600">メディア</div>
                <p class="c-news__text">
                「B.L.T.graduation2025中学・高校卒業」（3月31日(月)発売）の表紙・巻頭に正源司陽子、藤嶌果歩が登場！
            </p>
            </a>
            </li>
            <li class="pt-2">
            <a href="https://www.hinatazaka46.com/s/official/news/detail/M02348?ima=0000"><time class="c-news__date">2025.01.30</time>
            <div class=" text-yellow-600">メディア</div>
            <p class="c-news__text">
            1月31日(金)18:00～AIR-G'（FM北海道）「IMAREAL」に藤嶌果歩がコメント出演！
            </p>
            </a>
            </li>
            <li class="pt-2">
            <a href="https://www.hinatazaka46.com/s/official/news/detail/M02347?ima=0000"><time class="c-news__date">2025.01.30</time>
            <div class="text-yellow-600">メディア</div>
            <p class="c-news__text">
            1月31日(金)26:29～日本テレビ「夜バゲット」に正源司陽子・藤嶌果歩が出演！
            </p>
            </a>
            </li>
            <li class="pt-2">
            <a href="https://www.hinatazaka46.com/s/official/news/detail/M02330?ima=0000"><time class="c-news__date">2025.01.21</time>
            <div class="text-yellow-600">メディア</div>
            <p class="c-news__text">
            「アップトゥボーイ」vol.347（1月23日(木)発売）の表紙・巻頭に藤嶌果歩、中面・裏表紙に平尾帆夏が登場！
            </p>
            </a>
            </li>
            <li class="pt-2">
            <a href="https://www.hinatazaka46.com/s/official/news/detail/M02321?ima=0000"><time class="c-news__date">2025.01.01</time>
            <div class="text-yellow-600">メディア</div>
            <p class="c-news__text">
            1月2日(木)23:55〜テレビ東京「大正製薬presents プレミアMelodiX! スペシャル2025」に日向坂46 四期生が出演！
            </p>
            </a>
            </li>
        </ul>
        <a href="{{asset('/news')}}" class="pl-10">
            <h2 class="text-xl border-b-2 inline-block pt-6">VIEW ALL</h2>
        </a>
    </div>
</div>
</div>
<script src="{{ asset('/js/app.js') }}"></script>
@endsection