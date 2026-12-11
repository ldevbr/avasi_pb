<div class="from-(--b-background) via-(--b-accent) to-(--b-accent) overflow-x-clip">
    <div class="container mx-auto px-4">
        <div class="relative">
            <div class="relative z-50">
                <h1 class="font-heading text-(--b-heading) text-center text-4xl sm:text-5xl md:text-7xl font-bold max-w-6xl mx-auto mb-6">{{ $data['title'] }}</h1>
                @if ($elements['subtitle'] && filled($data['subtitle']))
                <p class="text-center text-(--b-heading) max-w-xl mx-auto text-lg mb-12">{{ $data['subtitle'] }}</p>
                @endif
                @if ($elements['extra_text'] && filled($data['extra_text']))
                <div class="mb-40 text-center">
                    <span class="group relative inline-block p-0.5 font-semibold overflow-hidden rounded-full">
                        <div class="relative z-50 flex items-center py-2 px-4 bg-(--b-heading) rounded-full transition duration-200 text-(--b-background)">
                            <p class="text-(--b-background)">{{ $data['extra_text'] }}</p>
                        </div>
                    </span>
                </div>
                @endif
                @if ($elements['image'])
                @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'w-full object-cover', 'placeholderClass' => 'w-full object-cover aspect-[4/3]'])
                @endif
            </div>
        </div>
    </div>
</div>
