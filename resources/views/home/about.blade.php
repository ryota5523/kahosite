@extends('layouts.app')
@section('content')

<div class="px-6 w-screen">
    <div class="mx-auto lg:w-1/2">
        <!-- サイト紹介 -->
        <div class="pt-3">
            <nav class="">
                <h1 class="inline-block relative text-xl font-Marcellus tracking-widest before:absolute before:left-0 before:top-1/2 before:w-8 before:h-[2px] before:bg-black before:content-['']">
                    <span class="pl-10">
                        About
                    </span> 
                </h1>
            </nav>
            <div class="text-sm">日向坂46四期生の藤嶌果歩ちゃんを応援する非公式ファンサイトです。</div>
        </div>

        <!-- 運用方針 -->
        <div class="pt-3">
            <nav class="pt-4">
                <h1 class="inline-block relative text-xl tracking-widest before:absolute before:left-0 before:top-1/2 before:w-8 before:h-[2px] before:bg-black before:content-['']">
                    <span class="pl-10">
                        運用方針
                    </span> 
                </h1>
            </nav>
            <div class="text-sm">
                <p>当サイトは、藤嶌果歩ちゃんのファンが集まり、応援の気持ちを共有するために運営されています。</p>
                <p>サイト内で使用する画像や動画等は、全て非公式なものであり、本人または事務所とは関係ありません。</p>
                <p>個人情報やプライバシーに関する配慮を大切にし、他のファンの方々と共にポジティブな交流を目指します。</p>
                <p>何か問題が発生した場合は、お問い合わせページからご連絡ください。</p>
            </div>
        </div>

        <!-- 免責事項 -->
        <div class="pt-3">
            <nav class="pt-4">
                <h1 class="inline-block relative text-xl tracking-widest before:absolute before:left-0 before:top-1/2 before:w-8 before:h-[2px] before:bg-black before:content-['']">
                    <span class="pl-10">
                        免責事項
                    </span> 
                </h1>
            </nav>
            <div class="text-sm">
                <p>当サイトに掲載されている情報は、正確性を期すよう努めていますが、必ずしも正確性を保証するものではありません。</p>
                <p>リンク先のサイトの内容については一切責任を負いませんので、各自でご確認の上、自己責任でご利用ください。</p>
            </div>
        </div>

        <!-- お問い合わせ -->
        <div class="pt-3">
            <nav class="pt-4">
                <h1 class="inline-block relative text-xl tracking-widest before:absolute before:left-0 before:top-1/2 before:w-8 before:h-[2px] before:bg-black before:content-['']">
                    <span class="pl-10">
                        お問い合わせ
                    </span> 
                </h1>
            </nav>
            <div class="text-sm pb-10">
                <p>当サイトについてのお問い合わせやご意見は、お気軽に以下の方法でご連絡ください。</p>
                <ul>
                    <li>X: <a href="https://twitter.com/kahosite" class="text-blue-400">@kahosite</a></li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
