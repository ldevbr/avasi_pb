<div class="overflow-x-clip">
    <div class="container max-w-8xl mx-auto px-4">
        <h1 class="font-heading text-(--b-heading) text-4xl md:text-5xl font-bold mb-4 text-center">{{ $data['title'] }}</h1>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="text-(--b-heading)/70 text-lg max-w-xl text-center mx-auto mb-20">{{ $data['subtitle'] }}</p>
        @endif
        <div class="rounded-xl px-8 md:px-12 pt-14 pb-8 bg-linear-to-b from-(--b-background) via-(--b-accent) to-(--b-accent) mb-10">
            <div class="flex flex-wrap items-center -m-4 mb-6">
                <div class="w-full lg:w-1/3 p-4">
                    @if ($elements['extra_text'] && filled($data['extra_text']))
                    <h2 class="font-heading text-(--b-heading) text-4xl md:text-5xl font-bold max-w-xs mb-6">{{ $data['extra_text'] }}</h2>
                    @endif
                    @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
                    <p class="text-(--b-heading)/70 max-w-xs">{{ $data['extra_text_2'] }}</p>
                    @endif
                </div>
                @if ($elements['image'])
                <div class="w-full lg:w-2/3 p-4">
                    @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'rounded-xl object-cover w-full', 'placeholderClass' => 'rounded-xl object-cover w-full aspect-[4/3]'])
                </div>
                @endif
            </div>
            @if ($elements['items'] && filled($data['items']))
            <div class="flex flex-wrap justify-between gap-6">
                @foreach ($data['items'] as $item)
                <div class="flex items-center gap-4">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewbox="0 0 20 20" fill="none">
                        <path d="M4.16666 10.8333L5.73222 12.3988C6.70853 13.3752 8.29145 13.3752 9.26774 12.3988L15.8333 5.83325" stroke="white" stroke-width="1.5" stroke-linecap="round"></path>
                    </svg>
                    <p class="text-(--b-heading) text-sm">{{ $item['text'] }}</p>
                </div>
                @endforeach
                </div>
            @endif
        </div>
        @foreach ($data['benefits'] as $item)
        <div class="rounded-xl px-8 md:px-12 py-20 bg-(--b-accent)/30 mb-10">
            <div class="flex flex-wrap items-center -m-4">
                <div class="w-full lg:w-2/3 p-4">
                    @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'rounded-xl object-cover w-full', 'placeholderClass' => 'rounded-xl object-cover w-full aspect-[4/3]'])
                </div>
                <div class="w-full lg:w-1/3 p-4">
                    <h2 class="font-heading text-(--b-background) text-4xl md:text-5xl font-bold max-w-xs mb-6">{{ $item['title'] }}</h2>
                    <p class="text-(--b-background)/70 max-w-xs">{{ $item['text'] }}</p>
                </div>
            </div>
        </div>
        @endforeach
        <div class="rounded-xl px-8 md:px-12 py-20 bg-(--b-accent)/30 mb-10">
            <div class="flex flex-wrap items-center -m-4">
                <div class="w-full lg:w-1/3 p-4">
                    @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
                    <h2 class="font-heading text-(--b-background) text-4xl md:text-5xl font-bold max-w-xs mb-6">{{ $data['extra_text_3'] }}</h2>
                    @endif
                    @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
                    <p class="text-(--b-background)/70 max-w-xs">{{ $data['extra_text_4'] }}</p>
                    @endif
                </div>
                @if ($elements['image_2'])
                <div class="w-full lg:w-2/3 p-4">
                    @include('page-builder.partials.image', ['image' => $data['image_2'], 'class' => 'rounded-xl object-cover w-full', 'placeholderClass' => 'rounded-xl object-cover w-full aspect-[4/3]'])
                </div>
                @endif
            </div>
        </div>
        </div>
</div>
