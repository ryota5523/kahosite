<div class="px-6 h-14 w-screen">
    <div class="">
        <nav class="lg:w-1/2 justify-between flex mx-auto">
            <div>
                <a href="/" class="top-3 font-serif">
                    <h1 class="text-xl">KAHO FUJISIMA
                        <span class="block text-xs">KAHORIN FANSITE</span>
                    </h1>
                </a>
                </div>
            <!-- メニューボタン -->
            <button id="button" type="button" class="fixed right-6 z-30 top-3 md:hidden">
                <svg id="bars" xmlns="http://www.w3.org/2000/svg" height="40px" viewBox="0 -960 960 960" width="40px" fill="#434343"><path d="M120-240v-66.67h720V-240H120Zm0-206.67v-66.66h720v66.66H120Zm0-206.66V-720h720v66.67H120Z"/></svg>
                <svg id="xmark" class="hidden" xmlns="http://www.w3.org/2000/svg" height="40px" viewBox="0 -960 960 960" width="40px" fill="#434343"><path d="m251.33-204.67-46.66-46.66L433.33-480 204.67-708.67l46.66-46.66L480-526.67l228.67-228.66 46.66 46.66L526.67-480l228.66 228.67-46.66 46.66L480-433.33 251.33-204.67Z"/></svg>
            </button>
            
            <!-- メニューリスト -->
            <ul id="menu" class="fixed top-0 left-0 z-20 w-full h-full bg-opacity-90 bg-white text-gray-600 
            flex items-center justify-center text-xl transition-all ease-linear font-Marcellus">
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
</div>
<script src="{{ asset('/js/app.js') }}"></script>