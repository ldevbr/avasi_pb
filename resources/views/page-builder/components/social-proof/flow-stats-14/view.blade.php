<div class="overflow-x-clip">
        <div class="pb-container">
            <div class="max-w-xl mb-20">
                <h2 class="pb-title text-(--b-heading) mb-20">{{ $data['title'] }}</h2>
            </div>
            @if ($elements['items'] && filled($data['items']))
            <div class="flex flex-wrap -mx-4">
                @foreach ($data['items'] as $item)
                <div class="w-full sm:w-1/3 px-4 mb-10 md:mb-0">
                    <div class="pt-8 border-t-2 border-(--b-accent)">
                        <h5 class="pb-heading text-(--b-heading) mb-4">{{ $item['title'] }}</h5>
                        <span class="text-(--b-heading) opacity-80">{{ $item['text'] }}</span>
                    </div>
                </div>
                @endforeach
                </div>
            @endif
        </div>
    </div>
