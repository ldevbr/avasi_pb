<div class="from-(--b-background) via-(--b-accent) to-(--b-accent) overflow-x-clip">
    <div class="pb-container">
        <div class="relative">
            <div class="relative z-50">
                <h1 class="pb-display pb-container text-(--b-heading) text-center mb-6">{{ $data['title'] }}</h1>
                @if ($elements['subtitle'] && filled($data['subtitle']))
                <p class="pb-lead text-center text-(--b-heading) max-w-xl mx-auto mb-12">{{ $data['subtitle'] }}</p>
                @endif
                @if ($elements['extra_text'] && filled($data['extra_text']))
                <div class="mb-40 text-center">
                    <div class="group relative inline-block p-0.5 font-semibold overflow-hidden rounded-full">
                        <div class="relative z-50 flex items-center py-2 px-4 bg-(--b-heading) rounded-full transition duration-200 text-(--b-background)">
                            <p class="text-(--b-background)">{{ $data['extra_text'] }}</p>
                        </div>
                    </div>
                </div>
                @endif
                @if ($elements['image'])
                @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'w-full aspect-[4/3] max-h-[40rem]'])
                @endif
            </div>
        </div>
    </div>
</div>
