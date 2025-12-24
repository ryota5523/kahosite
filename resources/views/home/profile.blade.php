@extends('layouts/app')
@section('content')
<div class="pt-4 w-screen">
    <!-- プロフィール -->
    <div class="mx-auto lg:w-1/2">
        <div class="md:flex md:justify-around">
            <nav>
                <h1 class="inline-block relative text-xl font-Marcellus tracking-widest before:absolute before:left-0 before:top-1/2 before:w-8 before:h-[2px] before:bg-black before:content-['']">
                    <span class="pl-10">
                        PROFILE
                    </span> 
                </h1>
            </nav>
            <div class="max-w pt-4">
                <img src="https://cdn.hinatazaka46.com/images/14/e39/7a5d6767ae33af1a7319529c461b5/1000_1000_102400.jpg" class="md:h-96 :w-62" alt="">
            </div>
            <div class="mt-8 ml-6 lg:my-auto">
                <div class="profile">
                    <div class="text-3xl text-left mb-1">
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
            </div>
        </div>
        <nav class="pt-10">
            <h1 class="inline-block relative text-xl font-Marcellus tracking-widest before:absolute before:left-0 before:top-1/2 before:w-8 before:h-[2px] before:bg-black before:content-['']">
                <span class="pl-10">
                    HISTORY
                </span> 
            </h1>
        </nav>
        <!-- 来歴 -->
        <div class="text-left md:block mx-6">
            <h1 class="text-xl py-3">2022年</h1>
            <p class="py-1 text-sm">・9月21日『日向坂46 新メンバー募集オーディション』に合格</p>
            <p class="py-1 text-sm">・10月26日発売の8thシングル『月と星が踊るMidnight』収録曲『ブルーベリー&ラズベリー』でシングル初参加</p>
            <h1 class="text-xl py-3">2023年</h1>
            <p class="py-1 text-sm">・7月26日発売の10thシングル『Am I ready?』収録曲『見たことない魔物』で初センターを務める</p>
            <h1 class="text-xl py-3">2024年</h1>
            <p class="py-1 text-sm">・5月8日発売の11thシングル『君はハニーデュー』で初の選抜入りをする</p>
            <p class="py-1 text-sm">・9月18日発売の12thシングル『絶対的第六感』で正源司陽子とのWセンターとして表題曲初センターを務める</p>
            <h1 class="text-xl py-3">2025年</h1>
            <p class="py-1 text-sm">・9月18日発売の12thシングル『絶対的第六感』で正源司陽子とのWセンターとして表題曲初センターを務める</p>
        </div>
        <nav class="pt-10">
            <h1 class="inline-block relative text-xl font-Marcellus tracking-widest before:absolute before:left-0 before:top-1/2 before:w-8 before:h-[2px] before:bg-black before:content-['']">
                <span class="pl-10">
                    RECOMMEND
                </span> 
            </h1>
        </nav>
        <!-- 日向坂ちゃんねるおすすめ動画 -->
        <div class="text-left mx-6 pt-3 pb-10">
            <p class="pt-2 text-sm">【奈良観光】東村芽依とガチデートしてみたら男前すぎて惚れ直した【めいかほ】</p>
            <div class="relative max-w-screen-lg mx-auto aspect-w-16 aspect-h-9">
                <iframe src="https://www.youtube.com/embed/skm91EgciZw?si=YdB0tWZx9NoEyM0y" 
                        title="YouTube video player" 
                        frameborder="0" 
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" 
                        allowfullscreen 
                        class="w-full h-full"></iframe>
            </div>
            <p class="pt-2 text-sm">【見たことない魔物】四期生が自由にコール動画を撮ってみた。</p>
            <div class="relative max-w-screen-lg mx-auto aspect-w-16 aspect-h-9">
                <iframe src="https://www.youtube.com/embed/94IJ-zkZeMM?si=bOl8fLrjZCjzBDLc" 
                        title="YouTube video player" 
                        frameborder="0" 
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" 
                        allowfullscreen 
                        class="w-full h-full"></iframe>
            </div>
            <p class="pt-2 text-sm">【のんびり北から】藤嶌果歩さんのきつねダンス【きつねりん降臨】</p>
            <div class="relative max-w-screen-lg mx-auto aspect-w-16 aspect-h-9">
                <iframe src="https://www.youtube.com/embed/UJThihts8ao?si=1pYixkyAB5bzro9x" 
                        title="YouTube video player" 
                        frameborder="0" 
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" 
                        allowfullscreen 
                        class="w-full h-full"></iframe>
            </div>
        </div>
    </div>
</div>
@endsection
