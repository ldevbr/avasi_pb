<div class="overflow-x-clip">
    <nav class="relative p-4">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
                <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-7 w-auto max-w-44 object-contain">
                @else
                <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
                @endif
                @if ($elements['subtitle'] && filled($data['subtitle']))
                <span class="text-sm pb-card hidden lg:block px-2 py-1 bg-(--b-accent)/10 border border-(--b-accent)/30 text-(--b-accent)">{{ $data['subtitle'] }}</span>
                @endif
            </div>
            <div class="hidden lg:flex gap-4">
                <x-pb::button :pb="$pb" :button="$data['button']" class="pb-btn-secondary pb-btn-sm gap-2"><x-slot:after><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewbox="0 0 16 16" fill="none"><path d="M14 6.66667H7.33333C4.38781 6.66667 2 9.05449 2 12V13.3333M14 6.66667L10 10.6667M14 6.66667L10 2.66667" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path></svg></x-slot:after></x-pb::button>
                <span class="bg-(--b-background) h-14 border border-(--b-text)/20 rounded-full px-5 py-3 inline-flex items-center justify-center hover:bg-(--b-surface) focus:bg-(--b-surface) focus:ring-4 focus:ring-(--b-text)/20 transition duration-200">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewbox="0 0 24 24" fill="none">
                        <path d="M4 6H20M4 12H20M13 18H20" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                </span>
            </div>
            <span class="lg:hidden">
                </span>
        @include('page-builder.partials.nav-toggle', ['menu' => $elements['menu'] ? $data['menu'] : null, 'button' => $data['button'] ?? null, 'class' => ''])
</div>
    </nav>
</div>
