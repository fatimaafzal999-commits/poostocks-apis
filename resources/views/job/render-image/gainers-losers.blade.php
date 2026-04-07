@extends('layouts.render-image')

@section('content')

        <div class="w-[1300px] h-[680px] bg-[#1A1A1B] mx-auto px-20 pt-28 bg-gainers-losers-card-1 bg-no-repeat bg-[length:800px] bg-[right_-6rem_bottom_-6rem]">

            <div class="flex gap-x-14">
                <img class="h-52 w-52 rounded-3xl" src="https://smc-dev-core-assets.s3.amazonaws.com/instrument-logos/{{ strtolower($symbol) }}.svg" onerror="this.onerror=null; this.src='/assets/images/default.svg';">
                <div class="self-center">
                    <h1 class="text-[110px] leading-[1.1] text-white font-extrabold"><span class="text-red-600">-{{ $percentChange }}</span> today</h1>
                    <h1 class="text-6xl text-white font-extrabold mt-5">Is <span class="text-[#FFB359]">${{ $symbol }}</span> a poo stock?</h1>
                </div>
            </div>

            <div class="bg-[#3C3C3C] h-[4px] w-1/3 my-20 opacity-50"></div>

            <div class="flex justify-between">

                <div class="flex gap-x-4">

                    <svg class="h-16" viewBox="0 0 13 13" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <g clip-path="url(#clip0_750_16227)">
                            <path d="M11.3735 2.10121C10.8274 1.61043 10.1266 1.35683 9.41876 1.37793C8.54009 1.37793 7.65322 1.73886 7.0047 2.40871L6.54298 2.88379L6.08126 2.40871C5.43205 1.73886 4.54611 1.37793 3.6672 1.37793C2.95939 1.37793 2.25931 1.61066 1.69236 2.10121C0.235952 3.36191 0.163061 5.6098 1.47603 6.96683L6.00415 11.6473C6.15392 11.8006 6.34611 11.8779 6.54064 11.8779C6.73592 11.8779 6.93181 11.8014 7.07994 11.6481L11.6057 6.96768C12.9227 5.60839 12.85 3.36074 11.3735 2.10121ZM10.7992 6.18496L6.54298 10.5865L2.28533 6.18496C1.5297 5.40449 1.35064 3.86464 2.42876 2.95175C3.36392 2.14222 4.64572 2.5416 5.27408 3.19011L6.54369 4.50074L7.81306 3.19011C8.43228 2.55097 9.71759 2.138 10.6584 2.95175C11.725 3.87636 11.5703 5.38808 10.7992 6.18496Z" fill="#F44336"/>
                        </g>
                        <defs>
                            <clipPath id="clip0_750_16227">
                                <rect width="12" height="12" fill="white" transform="translate(0.542969 0.62793)"/>
                            </clipPath>
                        </defs>
                    </svg>

                    <h2 class="text-white self-center text-5xl">Like for <span class="rounded-full font-extrabold py-2 px-6 ml-2 bg-red-500 text-white">NO</span></h2>

                </div>

                <div class="flex gap-x-4">

                    <svg class="h-16" viewBox="0 0 13 13" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <g clip-path="url(#clip0_750_16232)">
                            <path d="M11.8211 1.42035C11.6116 1.33466 11.3685 1.38154 11.208 1.54267L10.0241 2.7265C9.08125 1.8891 7.85781 1.37793 6.54297 1.37793C4.22266 1.37793 2.14914 2.93207 1.5018 5.1584C1.41461 5.45605 1.58594 5.76777 1.88406 5.85449C2.1843 5.94311 2.49485 5.76953 2.58133 5.47223C3.09063 3.72402 4.71953 2.50293 6.54297 2.50293C7.5536 2.50293 8.49649 2.88777 9.23125 3.52012L7.83367 4.9177C7.67254 5.07883 7.62494 5.32059 7.71135 5.53082C7.79852 5.74103 8.00362 5.87793 8.23143 5.87793H11.6041C11.9148 5.85684 12.168 5.62715 12.168 5.31543V1.94043C12.168 1.71262 12.032 1.50754 11.8211 1.42035ZM11.2 7.38027C10.9005 7.29238 10.5892 7.46451 10.5027 7.76254C9.99531 9.53184 8.36641 10.7529 6.52188 10.7529C5.51125 10.7529 4.56766 10.3681 3.8336 9.73551L5.23094 8.33816C5.39207 8.17703 5.43932 7.93902 5.35289 7.72879C5.28672 7.51855 5.08281 7.37793 4.83438 7.37793H1.48164C1.1711 7.37793 0.916565 7.62965 0.916565 7.9402V11.3152C0.916565 11.543 1.05353 11.7481 1.26367 11.8353C1.33328 11.8639 1.40641 11.8779 1.47906 11.8779C1.62555 11.8779 1.76922 11.8208 1.8768 11.7131L3.06063 10.5291C4.00235 11.367 5.22813 11.8779 6.52188 11.8779C8.84219 11.8779 10.9141 10.3238 11.5633 8.09746C11.6711 7.77871 11.4977 7.48809 11.2 7.38027Z" fill="#4CAF50"/>
                        </g>
                        <defs>
                            <clipPath id="clip0_750_16232">
                                <rect width="12" height="12" fill="white" transform="translate(0.542969 0.62793)"/>
                            </clipPath>
                        </defs>
                    </svg>

                    <h2 class="text-white self-center text-5xl">Retweet for <span class="rounded-full font-extrabold py-2 px-6 ml-2 bg-green-500 text-white">YES</span></h2>

                </div>


            </div>

        </div>

@endsection


