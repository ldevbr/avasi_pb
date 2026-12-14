<div class="relative overflow-x-clip">
    <h1 class="pb-title text-center mb-4 text-(--b-heading)">{{ $data['title'] }}</h1>
    @if ($elements['subtitle'] && filled($data['subtitle']))
    <p class="pb-lead text-center text-(--b-text) mb-20 max-w-lg mx-auto">{{ $data['subtitle'] }}</p>
    @endif
    <div class="overflow-hidden">
        <div class="flex overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
            @foreach ($data['testimonials'] as $item)
            <div class="shrink-0 w-full overflow-hidden snap-start">
                <div class="flex justify-center mb-12">
                    <div class="pb-card p-10 bg-(--b-surface) flex flex-col justify-between shrink-0">
                        <p class="pb-quote max-w-md">{{ $item['quote'] }}</p>
                        <div class="flex flex-wrap items-center gap-4">
                            @include('page-builder.partials.image', ['image' => $item['avatar'], 'role' => 'avatar', 'frame' => 'h-16 aspect-square w-auto'])
                            <div>
                                <p class="pb-heading">{{ $item['name'] }}</p>
                                <p class="text-sm text-(--b-text)">{{ $item['role'] }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="pb-card p-10 bg-(--b-accent)/10 flex flex-col justify-between shrink-0">
                        <p class="max-w-md">{{ $item['text'] }}</p>
                        <div class="flex flex-wrap items-center gap-4">
                            @include('page-builder.partials.image', ['image' => $item['avatar_2'], 'role' => 'avatar', 'frame' => 'h-16 aspect-square w-auto'])
                            <div>
                                <p>{{ $item['text_2'] }}</p>
                                <p class="text-sm text-(--b-text)">{{ $item['text_3'] }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="pb-card p-10 bg-(--b-accent)/10 flex flex-col justify-between shrink-0">
                        <p class="max-w-md">{{ $item['text_4'] }}</p>
                        <div class="flex flex-wrap items-center gap-4">
                            @include('page-builder.partials.image', ['image' => $item['avatar_3'], 'role' => 'avatar', 'frame' => 'h-16 aspect-square w-auto'])
                            <div>
                                <p>{{ $item['text_5'] }}</p>
                                <p class="text-sm text-(--b-text)">{{ $item['text_6'] }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
            </div>
    </div>
    <div class="flex flex-wrap justify-center gap-4">
        <span class="border border-(--b-text)/20 w-16 h-16 p-5 flex items-center justify-center text-(--b-text) hover:text-(--b-heading) hover:border-(--b-text)/20 transition duration-200 rounded-full">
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
</div>
