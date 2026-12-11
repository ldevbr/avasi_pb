<div class="overflow-x-clip">
    <nav class="relative p-4">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
                <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-7">
                @else
                <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
                @endif
                @if ($elements['subtitle'] && filled($data['subtitle']))
                <span class="hidden lg:block px-2 py-1 bg-(--b-accent)/10 border border-(--b-background)/20 rounded-3xl text-(--b-accent) text-xs font-medium tracking-tight">{{ $data['subtitle'] }}</span>
                @endif
            </div>
            <ul class="hidden lg:flex items-center gap-2">
                @if ($elements['items'] && filled($data['items']))
                @foreach ($data['items'] as $item)
                <li>
                    <span class="inline-block py-2 px-3 hover:bg-(--b-background)/10 transition duration-200 rounded-full">
                        <div class="flex items-center gap-2">
                            <span class="text-(--b-background) text-sm font-medium tracking-tight">{{ $item['text'] }}</span>
                            <svg xmlns="http://www.w3.org/2000/svg" width="17" height="16" viewbox="0 0 17 16" fill="none">
                                <path d="M12.848 6L8.18132 10.6667L3.51465 6" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                        </div>
                    </span>
                </li>
                @endforeach
                @endif
                <li>
                    @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'inline-block py-2 px-3 hover:bg-(--b-heading) transition duration-200 text-(--b-background) text-sm font-medium tracking-tight rounded-full'])
                </li>
                @if ($elements['secondary_button'])
                <li>
                    @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'inline-block py-2 px-3 hover:bg-(--b-heading) transition duration-200 text-(--b-background) text-sm font-medium tracking-tight rounded-full'])
                </li>
                @endif
                </ul>
            <div class="hidden lg:flex gap-4">
                @if ($elements['link'])
                @include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'pb-btn-secondary border px-5 py-3 h-14 inline-flex items-center justify-center text-sm font-semibold tracking-tight'])
                @endif
                @if ($elements['link_2'])
                <x-pb::button :pb="$pb" :button="$data['link_2']" class="pb-btn-secondary border px-5 py-3 h-14 inline-flex items-center justify-center gap-2"><x-slot:after><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewbox="0 0 16 16" fill="none"><path d="M14 6.66666H7.33333C4.38781 6.66666 2 9.05447 2 12V13.3333M14 6.66666L10 10.6667M14 6.66666L10 2.66666" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path></svg></x-slot:after></x-pb::button>
                @endif
            </div>
            <span class="lg:hidden">
                <svg class="navbar-burger text-(--b-background)" width="51" height="51" viewbox="0 0 56 56" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <rect width="56" height="56" rx="28" fill="currentColor"></rect>
                  <path d="M37 32H19M37 24H19" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
            </span>
        </div>
    </nav>
</div>
