<div class="overflow-x-clip">
    <div class="pb-container">
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="pb-lead text-center text-(--b-heading) mb-16">{{ $data['subtitle'] }}</p>
        @endif
        @foreach ($data['logos'] as $item)
        <div class="flex flex-wrap justify-center -m-4 mb-5 lg:mb-20">
            <div class="w-full sm:w-1/6 p-4">
                @include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'h-10 mx-auto w-32'])
            </div>
            <div class="w-full sm:w-1/6 p-4">
                @include('page-builder.partials.image', ['image' => $item['logo_2'], 'role' => 'logo', 'frame' => 'h-10 mx-auto w-32'])
            </div>
            <div class="w-full sm:w-1/6 p-4">
                @include('page-builder.partials.image', ['image' => $item['logo_3'], 'role' => 'logo', 'frame' => 'h-10 mx-auto w-32'])
            </div>
            <div class="w-full sm:w-1/6 p-4">
                @include('page-builder.partials.image', ['image' => $item['logo_4'], 'role' => 'logo', 'frame' => 'h-10 mx-auto w-32'])
            </div>
            <div class="w-full sm:w-1/6 p-4">
                @include('page-builder.partials.image', ['image' => $item['logo_5'], 'role' => 'logo', 'frame' => 'h-10 mx-auto w-32'])
            </div>
        </div>
        @endforeach
        <div class="text-center">
            <x-pb::button :pb="$pb" :button="$data['button']" class="pb-link inline-flex items-center gap-2 transition duration-200"><x-slot:after><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewbox="0 0 20 20" fill="none"><path d="M6.875 3.75L13.125 10L6.875 16.25" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg></x-slot:after></x-pb::button>
        </div>
    </div>
</div>
