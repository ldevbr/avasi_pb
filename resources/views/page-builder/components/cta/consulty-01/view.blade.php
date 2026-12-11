<div class="px-8 md:px-24 overflow-x-clip">
    <div class="flex flex-wrap -m-4">
        <div class="w-full lg:w-1/2 p-4">
            <div class="flex flex-col justify-between gap-8 h-full">
                <div>
                    <h1 class="font-heading tracking-tight text-4xl md:text-6xl font-medium mb-8 max-w-sm md:max-w-lg text-(--b-heading)">{{ $data['title'] }}</h1>
                    @if ($elements['subtitle'] && filled($data['subtitle']))
                    <p class="tracking-tight text-(--b-text) text-lg mb-8 max-w-lg">{{ $data['subtitle'] }}</p>
                    @endif
                    <x-pb::button :pb="$pb" :button="$data['button']" class="pb-btn-secondary h-16 px-6 py-4 inline-flex items-center justify-center gap-2"><x-slot:after><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewbox="0 0 16 16" fill="none"><path d="M14 6.66669H7.33333C4.38781 6.66669 2 9.0545 2 12V13.3334M14 6.66669L10 10.6667M14 6.66669L10 2.66669" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path></svg></x-slot:after></x-pb::button>
                </div>
                <div class="flex flex-wrap items-center gap-6">
                    @if ($elements['note'] && filled($data['note']))
                    <h2 class="font-heading tracking-tight text-4xl md:text-6xl font-medium text-(--b-heading)">{{ $data['note'] }}</h2>
                    @endif
                    @if ($elements['items'] && filled($data['items']))
                    <div>
                        @foreach ($data['items'] as $item)
                        <p class="tracking-tight text-lg font-semibold">{{ $item['text'] }}</p>
                        @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
        @if ($elements['image'])
        <div class="w-full lg:w-1/2 p-4">
            @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'w-full object-cover rounded-2xl', 'placeholderClass' => 'w-full object-cover rounded-2xl aspect-[4/3]'])
        </div>
        @endif
    </div>
</div>
