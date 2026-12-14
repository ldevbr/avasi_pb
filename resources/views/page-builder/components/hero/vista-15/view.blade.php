<div class="relative overflow-hidden overflow-x-clip">
    <div class="pb-container">
        <div>
            <div class="relative z-50">
                @if ($elements['items'] && filled($data['items']))
                @foreach ($data['items'] as $item)
                <p class="text-sm mb-6 uppercase text-(--b-accent)">{{ $item['text'] }}</p>
                @endforeach
                @endif
                <h1 class="pb-display text-(--b-heading) max-w-5xl mb-6">{{ $data['title'] }}</h1>
                <span class="bg-linear-to-t from-(--b-background) via-(--b-accent) to-(--b-accent) rounded-full p-px text-(--b-heading) group inline-block">
                    </span>
              @if ($elements['subtitle'] && filled($data['subtitle']))
              <div class="group relative inline-block p-0.5 font-semibold overflow-hidden rounded-full hover:shadow-none focus:shadow-none">
                        <div class="relative z-50 flex items-center py-2 px-4 bg-(--b-accent) group-hover:bg-(--b-accent) group-focus:bg-(--b-accent) rounded-full transition duration-200">
                            <p class="pb-lead text-(--b-button-text)">{{ $data['subtitle'] }}</p>
                        </div>
                    </div>
              @endif
            </div>
        </div>
    </div>
</div>
