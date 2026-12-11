<div class="px-8 md:px-24 overflow-x-clip">
    <div class="relative mb-6">
        @if ($elements['background'] && ($backgroundUrl = $pb->image($data['background'])))
        <img src="{{ $backgroundUrl }}" alt="" class="absolute inset-0 w-full h-full object-cover rounded-2xl" aria-hidden="true">
        <div class="absolute inset-0 bg-(--b-background)/60" aria-hidden="true"></div>
        @endif
        <div class="absolute left-8 bottom-8 md:left-14 md:bottom-14">
            <h1 class="font-heading tracking-tight text-(--b-heading) text-4xl md:text-5xl lg:text-6xl font-medium max-w-sm md:max-w-xl lg:max-w-2xl">{{ $data['title'] }}</h1>
        </div>
    </div>
    <div class="flex flex-wrap -m-4">
        @foreach ($data['benefits'] as $item)
        <div class="w-full lg:w-1/3 p-4">
            <div class="bg-(--b-heading) rounded-2xl p-10 h-full text-(--b-background)">
                <div class="bg-(--b-heading) rounded-full w-20 h-20 flex items-center justify-center mb-10 text-(--b-background)">
                    <svg xmlns="http://www.w3.org/2000/svg" width="38" height="38" viewbox="0 0 38 38" fill="none">
                        <path d="M19 6.89411C20.1605 5.57928 21.8584 4.75 23.75 4.75C27.2478 4.75 30.0833 7.58553 30.0833 11.0833C30.0833 14.5811 27.2478 17.4167 23.75 17.4167C21.8584 17.4167 20.1605 16.5874 19 15.2726M23.75 33.25H4.75V31.6667C4.75 26.42 9.00329 22.1667 14.25 22.1667C19.4967 22.1667 23.75 26.42 23.75 31.6667V33.25ZM23.75 33.25H33.25V31.6667C33.25 26.42 28.9967 22.1667 23.75 22.1667C22.0196 22.1667 20.3973 22.6293 19 23.4376M20.5833 11.0833C20.5833 14.5811 17.7478 17.4167 14.25 17.4167C10.7522 17.4167 7.91667 14.5811 7.91667 11.0833C7.91667 7.58553 10.7522 4.75 14.25 4.75C17.7478 4.75 20.5833 7.58553 20.5833 11.0833Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                </div>
                <p class="tracking-tight text-xl font-semibold mb-4">{{ $item['title'] }}</p>
                <p class="tracking-tight text-(--b-background) max-w-xs">{{ $item['text'] }}</p>
            </div>
        </div>
        @endforeach
        </div>
</div>
