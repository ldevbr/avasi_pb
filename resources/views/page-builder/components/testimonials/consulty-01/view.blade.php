<div class="px-8 md:px-20 bg-center bg-no-repeat bg-cover relative overflow-x-clip">
    @if ($elements['background'] && ($backgroundUrl = $pb->image($data['background'])))
    <img src="{{ $backgroundUrl }}" alt="" class="absolute inset-0 size-full object-cover" aria-hidden="true">
    <div class="absolute inset-0 bg-(--b-background)/60" aria-hidden="true"></div>
    @endif
    @if ($elements['image'])
    @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'mb-8 mx-auto h-14', 'placeholderClass' => 'mb-8 mx-auto h-14 w-full'])
    @endif
    <div class="flex items-center justify-between gap-4 mb-14 relative">
        <span class="relative z-20 border border-(--b-text)/20 w-16 h-16 p-5 hidden lg:flex items-center justify-center text-(--b-text) hover:text-(--b-heading) hover:border-(--b-text)/20 transition duration-200 rounded-full">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewbox="0 0 24 24" fill="none">
                <path d="M10 19L3 12M3 12L10 5M3 12L21 12" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
        </span>
        <div class="overflow-hidden">
            <div class="flex overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
                <div class="shrink-0 w-full snap-start">
                    <p class="text-(--b-heading) text-2xl md:text-4xl text-center max-w-6xl mx-auto tracking-tight">{{ $data['title'] }}</p>
                </div>
                @if ($elements['subtitle'] && filled($data['subtitle']))
                <div class="shrink-0 block w-full snap-start">
                    <p class="text-(--b-heading) text-2xl md:text-4xl text-center max-w-6xl mx-auto tracking-tight">{{ $data['subtitle'] }}</p>
                </div>
                @endif
                @if ($elements['extra_text'] && filled($data['extra_text']))
                <div class="shrink-0 block w-full snap-start">
                    <p class="text-(--b-heading) text-2xl md:text-4xl text-center max-w-6xl mx-auto tracking-tight">{{ $data['extra_text'] }}</p>
                </div>
                @endif
            </div>
        </div>
        <span class="border border-(--b-text)/20 w-16 h-16 p-5 hidden lg:flex items-center justify-center text-(--b-text) hover:text-(--b-heading) hover:border-(--b-text)/20 transition duration-200 rounded-full">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewbox="0 0 24 24" fill="none">
                <path d="M14 5L21 12M21 12L14 19M21 12L3 12" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
        </span>
    </div>
    <div class="flex lg:hidden gap-4 justify-center mb-12 relative">
        <span class="relative z-20 border border-(--b-text)/20 w-16 h-16 p-5 flex items-center justify-center text-(--b-text) hover:text-(--b-heading) hover:border-(--b-text)/20 transition duration-200 rounded-full">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewbox="0 0 24 24" fill="none">
                <path d="M10 19L3 12M3 12L10 5M3 12L21 12" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
        </span>
        <span class="border border-(--b-text)/20 w-16 h-16 p-5 flex items-center justify-center text-(--b-text) hover:text-(--b-heading) hover:border-(--b-text)/20 transition duration-200 rounded-full">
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
                    @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'h-11', 'placeholderClass' => 'h-11 w-full'])
                    <p class="tracking-tight text-lg font-medium">{{ $item['text'] }}</p>
                </div>
            </div>
            @endforeach
            </div>
    </div>
    @endif
</div>
