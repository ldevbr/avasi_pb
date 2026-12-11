<div class="overflow-x-clip">
    <div class="container mx-auto px-4">
        <div class="flex flex-wrap items-center -m-4">
            <div class="w-full lg:w-1/2 p-4">
                <h1 class="font-heading text-4xl lg:text-5xl font-bold mb-6 max-w-xs lg:max-w-md text-(--b-heading)">{{ $data['title'] }}</h1>
                @if ($elements['subtitle'] && filled($data['subtitle']))
                <p class="text-(--b-text) mb-6 max-w-md">{{ $data['subtitle'] }}</p>
                @endif
                <div class="flex flex-wrap items-center gap-2">
                    @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn px-6 py-3 block text-center mb-4 sm:mb-0 w-full sm:w-auto text-sm font-bold'])
                    @if ($elements['secondary_button'])
                    <x-pb::button :pb="$pb" :button="$data['secondary_button']" class="inline-flex items-center mx-auto sm:mx-0 gap-2 text-(--b-accent) hover:text-(--b-accent) transition duration-200 text-sm font-bold px-6"><x-slot:after><span><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewbox="0 0 24 24" fill="none"><path d="M4 12H20" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path><path d="M14 18L20 12L14 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg></span></x-slot:after></x-pb::button>
                    @endif
                </div>
            </div>
            @if ($elements['images'] && filled($data['images']))
            <div class="w-full lg:w-1/2 p-4 relative">
                <div class="mx-auto flex flex-col w-72">
                    @foreach ($data['images'] as $item)
                    <div class="flex justify-end items-end">
                        @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'ml-auto w-72 h-72 object-cover', 'placeholderClass' => 'ml-auto w-72 h-72 object-cover'])
                    </div>
                    @endforeach
                    </div>
            </div>
            @endif
        </div>
    </div>
</div>
