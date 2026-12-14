<div class="p-8 overflow-x-clip">
    <div class="flex items-center justify-between overflow-x-auto snap-x snap-mandatory [scrollbar-width:thin]">
        <span class="pb-card w-10 h-10 shrink-0 border border-(--b-text)/20 inline-flex items-center justify-center bg-(--b-background) hover:bg-(--b-surface) transition duration-200 focus:ring-3 focus:ring-(--b-text)/20 snap-start">
            <svg xmlns="http://www.w3.org/2000/svg" width="10" height="8" viewbox="0 0 10 8" fill="none">
                <path d="M1 4H9" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                <path d="M1 1H9" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                <path d="M1 7H9" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
        </span>
        <div class="flex items-center gap-4 snap-start">
            @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
            <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-10 rounded-2xl w-auto max-w-44 object-contain">
            @else
            <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
            @endif
            @if ($elements['items'] && filled($data['items']))
            <div>
                @foreach ($data['items'] as $item)
                <p class="text-sm text-(--b-accent) mb-1">{{ $item['text'] }}</p>
                @endforeach
                </div>
            @endif
            <span class="inline-block">
                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewbox="0 0 12 12" fill="none">
                    <g clip-path="url(#clip0_713_85)">
                      <path d="M6 1V10.3333" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                      <path d="M1 7L6 11L11 7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                    </g>
                    <defs>
                      <clippath>
                        <rect width="12" height="12" fill="white"></rect>
                      </clippath>
                    </defs>
                </svg>
            </span>
        </div>
    @include('page-builder.partials.nav-toggle', ['menu' => $elements['menu'] ? $data['menu'] : null, 'button' => $data['button'] ?? null, 'class' => ''])
</div>
</div>
