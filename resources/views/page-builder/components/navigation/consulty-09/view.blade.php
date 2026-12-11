<div class="overflow-x-clip">
    <nav class="relative p-4">
        <div class="flex items-center justify-between lg:pb-4 lg:border-b border-(--b-text)/20 lg:mb-4">
            <div class="flex items-center gap-3">
                @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
                <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-7">
                @else
                <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
                @endif
                @if ($elements['subtitle'] && filled($data['subtitle']))
                <span class="hidden lg:block px-2 py-1 bg-(--b-accent)/10 border border-(--b-accent)/30 rounded-3xl text-(--b-accent) text-xs font-medium tracking-tight">{{ $data['subtitle'] }}</span>
                @endif
            </div>
            @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary h-11 px-4 py-2 hidden lg:inline-flex items-center justify-center tracking-tight text-sm font-semibold'])
            <span class="lg:hidden">
                <svg class="navbar-burger text-(--b-heading)" width="51" height="51" viewbox="0 0 56 56" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <rect width="56" height="56" rx="28" fill="currentColor"></rect>
                  <path d="M37 32H19M37 24H19" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
            </span>
        </div>
        <ul class="hidden lg:flex items-center gap-2">
            @if ($elements['items'] && filled($data['items']))
            @foreach ($data['items'] as $item)
            <li>
                <span class="inline-block py-2 px-3 hover:bg-(--b-surface) group transition duration-200 rounded-full">
                    <div class="flex items-center gap-2">
                        <span class="group-hover:text-(--b-heading) text-sm font-medium tracking-tight">{{ $item['text'] }}</span>
                        <div class="group-hover:text-(--b-heading) transition duration-200">
                            <svg xmlns="http://www.w3.org/2000/svg" width="17" height="16" viewbox="0 0 17 16" fill="none">
                                <path d="M12.848 6L8.18132 10.6667L3.51465 6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                        </div>
                    </div>
                </span>
            </li>
            @endforeach
            @endif
            @if ($elements['secondary_button'])
            <li>
                @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'inline-block py-2 px-3 hover:bg-(--b-surface) hover:text-(--b-heading) transition duration-200 text-sm font-medium tracking-tight rounded-full'])
            </li>
            @endif
            @if ($elements['link'])
            <li>
                @include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'inline-block py-2 px-3 hover:bg-(--b-surface) hover:text-(--b-heading) transition duration-200 text-sm font-medium tracking-tight rounded-full'])
            </li>
            @endif
            </ul>
    </nav>
</div>
