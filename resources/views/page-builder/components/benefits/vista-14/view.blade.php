<div class="overflow-x-clip">
    <div class="pb-container">
        @foreach ($data['benefits'] as $item)
        <p class="pb-heading uppercase text-(--b-accent) mb-4">{{ $item['title'] }}</p>
        @endforeach
        <h1 class="pb-title text-(--b-heading) mb-4">{{ $data['title'] }}</h1>
        <div class="pb-card border border-(--b-text)/20 py-6 pr-6 pl-6 md:pl-14 mb-10">
            <div class="flex flex-wrap items-center -m-4 mb-6">
                <div class="w-full lg:w-1/3 p-4">
                    @if ($elements['image'])
                    <div class="rounded-full border border-(--b-accent) w-14 h-14 flex items-center justify-center mb-6">
                        <div class="bg-(--b-accent) w-11 h-11 rounded-full border border-(--b-text)/10 flex items-center justify-center">
                            @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'h-6 w-full'])
                        </div>
                    </div>
                    @endif
                    @if ($elements['subtitle'] && filled($data['subtitle']))
                    <h2 class="pb-lead text-(--b-heading) max-w-xs">{{ $data['subtitle'] }}</h2>
                    @endif
                </div>
                @if ($elements['image_2'])
                <div class="w-full lg:w-2/3 p-4">
                    <div class="rounded-xl px-6 md:px-12 py-14 bg-linear-to-t from-(--b-background) via-(--b-accent) to-(--b-accent)">
                        @include('page-builder.partials.image', ['image' => $data['image_2'], 'role' => 'photo', 'frame' => 'w-full h-full pb-media'])
                    </div>
                </div>
                @endif
            </div>
            @if ($elements['items_2'] && filled($data['items_2']))
            <div class="flex flex-wrap justify-between gap-6">
                @foreach ($data['items_2'] as $item)
                <div class="flex items-center gap-4">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewbox="0 0 20 20" fill="none">
                        <path d="M4.16666 10.8333L5.73222 12.3988C6.70853 13.3752 8.29145 13.3752 9.26774 12.3988L15.8333 5.83325" stroke="white" stroke-width="1.5" stroke-linecap="round"></path>
                    </svg>
                    <p class="text-sm text-(--b-heading)">{{ $item['text'] }}</p>
                </div>
                @endforeach
                </div>
            @endif
        </div>
        @if ($elements['items'] && filled($data['items']))
        @foreach ($data['items'] as $item)
        <div class="pb-card border border-(--b-text)/20 py-6 pr-6 pl-6 md:pl-14 mb-10">
            <div class="flex flex-wrap items-center -m-4">
                <div class="w-full lg:w-1/3 p-4">
                    <div class="rounded-full border border-(--b-accent) w-14 h-14 flex items-center justify-center mb-6">
                        <div class="bg-(--b-accent) w-11 h-11 rounded-full border border-(--b-text)/10 flex items-center justify-center">
                            @include('page-builder.partials.image', ['image' => $item['image'], 'role' => 'photo', 'frame' => 'h-6 w-full'])
                        </div>
                    </div>
                    <h2 class="text-(--b-heading) max-w-xs">{{ $item['text'] }}</h2>
                </div>
                <div class="w-full lg:w-2/3 p-4">
                    <div class="rounded-xl px-6 md:px-12 py-14 bg-linear-to-b from-(--b-background) via-(--b-accent) to-(--b-accent)">
                        @include('page-builder.partials.image', ['image' => $item['image_2'], 'role' => 'photo', 'frame' => 'w-full h-full pb-media'])
                    </div>
                </div>
            </div>
        </div>
        @endforeach
        @endif
        </div>
</div>
