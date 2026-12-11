<div class="overflow-x-clip">
    <div class="container mx-auto px-4">
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="font-heading text-center text-(--b-background) text-2xl font-bold mb-16">{{ $data['subtitle'] }}</p>
        @endif
        @foreach ($data['logos'] as $item)
        <div class="flex flex-wrap justify-center -m-4 mb-5 lg:mb-20">
            <div class="w-full sm:w-1/6 p-4">
                @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => 'h-10 mx-auto', 'placeholderClass' => 'h-10 mx-auto h-8 w-28'])
            </div>
            <div class="w-full sm:w-1/6 p-4">
                @include('page-builder.partials.image', ['image' => $item['logo_2'], 'class' => 'h-10 mx-auto', 'placeholderClass' => 'h-10 mx-auto h-8 w-28'])
            </div>
            <div class="w-full sm:w-1/6 p-4">
                @include('page-builder.partials.image', ['image' => $item['logo_3'], 'class' => 'h-10 mx-auto', 'placeholderClass' => 'h-10 mx-auto h-8 w-28'])
            </div>
            <div class="w-full sm:w-1/6 p-4">
                @include('page-builder.partials.image', ['image' => $item['logo_4'], 'class' => 'h-10 mx-auto', 'placeholderClass' => 'h-10 mx-auto h-8 w-28'])
            </div>
            <div class="w-full sm:w-1/6 p-4">
                @include('page-builder.partials.image', ['image' => $item['logo_5'], 'class' => 'h-10 mx-auto', 'placeholderClass' => 'h-10 mx-auto h-8 w-28'])
            </div>
        </div>
        @endforeach
        <div class="text-center">
            <x-pb::button :pb="$pb" :button="$data['button']" class="inline-flex items-center gap-2 text-(--b-background) transition duration-200"><x-slot:after><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewbox="0 0 20 20" fill="none"><path d="M6.875 3.75L13.125 10L6.875 16.25" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg></x-slot:after></x-pb::button>
        </div>
    </div>
</div>
