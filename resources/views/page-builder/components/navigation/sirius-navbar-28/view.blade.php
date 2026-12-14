<div class="p-8 overflow-x-clip">
    <div class="flex items-center justify-between flex-wrap gap-4">
        <div class="flex items-center">
            <div class="pb-card w-10 h-10 flex items-center justify-center border border-(--b-text)/20 mr-4">
                @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
                <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-8 w-auto max-w-44 object-contain">
                @else
                <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
                @endif
            </div>
            @if ($elements['subtitle'] && filled($data['subtitle']))
            <p class="text-(--b-accent) mr-2">{{ $data['subtitle'] }}</p>
            @endif
            <span class="inline-block">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewbox="0 0 16 16" fill="none">
                    <path d="M8 5.99998V1.33331" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                    <path d="M10.6666 3.99998L7.99992 1.33331L5.33325 3.99998" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                    <path d="M8 10V14.3333" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                    <path d="M5.33325 12L7.99992 14.6667L10.6666 12" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
            </span>
        </div>
        <div class="flex items-center flex-wrap gap-2">
            <span class="pb-card w-10 h-10 shrink-0 border border-(--b-text)/20 inline-flex items-center justify-center bg-(--b-background) hover:bg-(--b-surface) transition duration-200 focus:ring-3 focus:ring-(--b-text)/20">
                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewbox="0 0 12 12" fill="none">
                    <g clip-path="url(#clip0_1616_1239)">
                      <path d="M5.4375 9.375C7.61212 9.375 9.375 7.61212 9.375 5.4375C9.375 3.26288 7.61212 1.5 5.4375 1.5C3.26288 1.5 1.5 3.26288 1.5 5.4375C1.5 7.61212 3.26288 9.375 5.4375 9.375Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                      <path d="M8.22156 8.22192L10.4997 10.5001" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                    </g>
                    <defs>
                      <clippath>
                        <rect width="12" height="12" fill="white"></rect>
                      </clippath>
                    </defs>
                </svg>
            </span>
            <span class="pb-card w-10 h-10 shrink-0 border border-(--b-text)/20 inline-flex items-center justify-center bg-(--b-background) hover:bg-(--b-surface) transition duration-200 focus:ring-3 focus:ring-(--b-text)/20">
                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewbox="0 0 12 12" fill="none">
                    <path d="M2.12974 8.29964C1.57041 7.35675 1.37453 6.2421 1.57887 5.165C1.78322 4.0879 2.37374 3.12245 3.23955 2.44994C4.10535 1.77742 5.18688 1.4441 6.28105 1.51257C7.37522 1.58104 8.40676 2.04659 9.18197 2.8218C9.95718 3.597 10.4227 4.62854 10.4912 5.72271C10.5597 6.81688 10.2264 7.89841 9.55386 8.76422C8.88135 9.63003 7.9159 10.2206 6.8388 10.4249C5.76171 10.6293 4.64706 10.4334 3.70416 9.87406L3.70417 9.87401L2.14931 10.3183C2.08498 10.3366 2.01691 10.3375 1.95214 10.3207C1.88738 10.3039 1.82828 10.2701 1.78097 10.2228C1.73366 10.1755 1.69986 10.1164 1.68308 10.0516C1.6663 9.98687 1.66714 9.9188 1.68552 9.85447L2.12977 8.29961L2.12974 8.29964Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
            </span>
            <span class="pb-card w-10 h-10 shrink-0 border border-(--b-text)/20 inline-flex items-center justify-center bg-(--b-background) hover:bg-(--b-surface) transition duration-200 focus:ring-3 focus:ring-(--b-text)/20">
                <svg xmlns="http://www.w3.org/2000/svg" width="10" height="12" viewbox="0 0 10 12" fill="none">
                    <path d="M4 11H6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                    <path d="M1.6988 4.14999C1.69819 3.73489 1.78393 3.32378 1.95108 2.94036C2.11823 2.55694 2.36348 2.20879 2.6727 1.91598C2.98192 1.62317 3.34899 1.39148 3.75275 1.23429C4.15651 1.07709 4.58897 0.997483 5.02522 1.00006C6.84554 1.01294 8.30157 2.45262 8.30157 4.18953V4.49999C8.30157 6.06693 8.64611 6.9762 8.94956 7.47317C8.98225 7.52627 8.99965 7.58663 8.99999 7.64817C9.00034 7.70971 8.98362 7.77025 8.95153 7.82368C8.91944 7.87711 8.87311 7.92155 8.81721 7.9525C8.76131 7.98346 8.69783 7.99984 8.63315 8H1.36685C1.30217 7.99984 1.23867 7.98345 1.18277 7.95249C1.12686 7.92153 1.08053 7.87708 1.04844 7.82364C1.01636 7.7702 0.999648 7.70965 1.00001 7.64811C1.00036 7.58656 1.01777 7.52619 1.05048 7.47309C1.3541 6.97611 1.69879 6.06685 1.69879 4.49999L1.6988 4.14999Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
            </span>
            <div class="flex items-center gap-4">
                @if ($elements['image'])
                @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'w-10 h-10 pb-media'])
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
        </div>
    @include('page-builder.partials.nav-toggle', ['menu' => $elements['menu'] ? $data['menu'] : null, 'button' => $data['button'] ?? null, 'class' => ''])
</div>
</div>
