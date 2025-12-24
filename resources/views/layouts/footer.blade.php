<div class="">
    <ul class="grid grid-cols-2 gap-4 text-sm font-Marcellus text-gray-700 text-center p-20">
        <li><a href="{{ url('/profile') }}" class="hover:text-blue-500 transition duration-300 inline-block">PROFILE</a></li>
        <li><a href="{{ url('/blog') }}" class="hover:text-blue-500 transition duration-300 inline-block">BLOG</a></li>
        <li><a href="{{ url('/about') }}" class="hover:text-blue-500 transition duration-300 inline-block">ABOUT</a></li>
        <li><a href="{{ url('https://store.plusmember.jp/hinatazaka46/products/list.php?name=%E8%97%A4%E5%B6%8C')}}" target="_blank" class="hover:text-blue-500 transition duration-300 inline-block">SHOP</a></li>
        <li class="col-span-2"><a href="{{ url('/news') }}" class="hover:text-blue-500 transition duration-300 inline-block">NEWS</a></li>
    </ul>
    

    <div class="px-8 pt-10 pb-10 lg:w-1/2 mx-auto">
        <ul class="flex space-x-4 justify-center">
            <li>
                <a href="https://www.hinatazaka46.com/s/official/?ima=0000" class="hover:opacity-80" target="_blank">
                    <img src="{{ asset('src/hinata-logo.svg') }}" alt="Hinata Logo" class="w-auto h-12">
                </a>
            </li>
            <li>
                <a href="https://x.com/kahosite" class="hover:opacity-80" target="_blank">
                    <img src="{{ asset('src/x-logo.jpg') }}" alt="X Logo" class="w-auto h-12">
                </a>
            </li>
        </ul>
        
    
        <div class="mt-4 text-[8px] text-center">
            <p>© 2024 kahosite, developing by @kahosite</p>
            <p>このサイトは、Seed &amp; Flower合同会社その他各種権利者から許諾等を得ているものではありません。</p>
        </div>
    </div>
    
        </div>