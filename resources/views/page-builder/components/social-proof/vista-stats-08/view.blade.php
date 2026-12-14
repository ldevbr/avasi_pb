<div class="overflow-x-clip">
    <div class="pb-container">
        <div class="pb-container">
            <div class="pb-card bg-(--b-accent) p-8 relative overflow-hidden">
                <div class="w-full lg:w-2/3 ml-auto">
                    @if ($elements['subtitle'] && filled($data['subtitle']))
                    <p class="pb-lead flex flex-wrap items-center gap-4 text-(--b-background) mb-16">{{ $data['subtitle'] }}</p>
                    @endif
                    @if ($elements['stats'] && filled($data['stats']))
                    <div class="flex flex-wrap -m-4">
                        @foreach ($data['stats'] as $item)
                        <div class="w-full lg:w-1/3 p-4">
                            <div class="pb-card bg-(--b-background)/20 p-9">
                                <h2 class="pb-stat text-center text-(--b-background) mb-2">{{ $item['value'] }}</h2>
                                <p class="text-(--b-background)/50 text-center">{{ $item['label'] }}</p>
                            </div>
                        </div>
                        @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
