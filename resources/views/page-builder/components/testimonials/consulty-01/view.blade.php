<div class="px-8 md:px-20 bg-center bg-no-repeat bg-cover relative overflow-x-clip">
    @if ($elements['background'] && ($backgroundUrl = $pb->image($data['background'])))
    <img src="{{ $backgroundUrl }}" alt="" class="absolute inset-0 size-full object-cover" aria-hidden="true">
    <div class="absolute inset-0 bg-(--b-background)/70" aria-hidden="true"></div>
    @endif
    @if ($elements['image'])
    @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'mb-8 mx-auto h-14 w-full'])
    @endif
    <div class="flex items-center justify-between gap-4 mb-14 relative">
        <span class="relative z-20 border border-(--b-text)/20 w-16 h-16 p-5 hidden lg:flex items-center justify-center text-(--b-text) hover:text-(--b-background) hover:border-(--b-text)/20 transition duration-200 rounded-full">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewbox="0 0 24 24" fill="none">
                <path d="M10 19L3 12M3 12L10 5M3 12L21 12" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
        </span>
        <div class="overflow-hidden">
            <h2 class="pb-title mb-12 text-(--b-heading)">{{ $data['title'] }}</h2>
                <div class="flex overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
                @foreach ($data['testimonials'] as $item)
                <div class="shrink-0 w-full snap-start">
                    <p class="pb-quote pb-container text-(--b-heading) text-center">{{ $item['quote'] }}</p>
                </div>
                @endforeach
                </div>
        </div>
        <span class="border border-(--b-text)/20 w-16 h-16 p-5 hidden lg:flex items-center justify-center text-(--b-text) hover:text-(--b-background) hover:border-(--b-text)/20 transition duration-200 rounded-full">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewbox="0 0 24 24" fill="none">
                <path d="M14 5L21 12M21 12L14 19M21 12L3 12" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
        </span>
    </div>
    <div class="flex lg:hidden gap-4 justify-center mb-12 relative">
        <span class="relative z-20 border border-(--b-text)/20 w-16 h-16 p-5 flex items-center justify-center text-(--b-text) hover:text-(--b-background) hover:border-(--b-text)/20 transition duration-200 rounded-full">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewbox="0 0 24 24" fill="none">
                <path d="M10 19L3 12M3 12L10 5M3 12L21 12" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
        </span>
        <span class="border border-(--b-text)/20 w-16 h-16 p-5 flex items-center justify-center text-(--b-text) hover:text-(--b-background) hover:border-(--b-text)/20 transition duration-200 rounded-full">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewbox="0 0 24 24" fill="none">
                <path d="M14 5L21 12M21 12L14 19M21 12L3 12" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
        </span>
    </div>
    @if ($elements['items'] && filled($data['items']))
    <div class="overflow-hidden relative">
        <div class="flex overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
            @foreach ($data['items'] as $item)
            <div class="shrink-0 w-full snap-start">
                <div class="border-t border-(--b-text)/10 pt-6 flex items-center justify-center gap-3 flex-wrap max-w-3xl mx-auto">
                    @include('page-builder.partials.image', ['image' => $item['image'], 'role' => 'photo', 'frame' => 'h-11 w-full'])
                    <p>{{ $item['text'] }}</p>
                </div>
            </div>
            @endforeach
            </div>
    </div>
    @endif
</div>
