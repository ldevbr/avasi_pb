<div class="overflow-x-clip">
    <div class="pb-container">
        <div class="flex flex-wrap items-center -m-4">
            <div class="w-full lg:w-1/2 p-4">
                <h1 class="pb-title mb-6 max-w-xs lg:max-w-md text-(--b-heading)">{{ $data['title'] }}</h1>
                @if ($elements['subtitle'] && filled($data['subtitle']))
                <p class="pb-lead text-(--b-text) mb-6 max-w-md">{{ $data['subtitle'] }}</p>
                @endif
                <div class="flex flex-wrap items-center gap-2">
                    @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn mb-4 sm:mb-0 w-full sm:w-auto'])
                    @if ($elements['secondary_button'])
                    <x-pb::button :pb="$pb" :button="$data['secondary_button']" class="pb-link inline-flex items-center mx-auto sm:mx-0 gap-2 transition duration-200 px-6"><x-slot:after><span><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewbox="0 0 24 24" fill="none"><path d="M4 12H20" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path><path d="M14 18L20 12L14 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg></span></x-slot:after></x-pb::button>
                    @endif
                </div>
            </div>
            @if ($elements['images'] && filled($data['images']))
            <div class="w-full lg:w-1/2 p-4 relative">
                <div class="mx-auto flex flex-col w-72">
                    @foreach ($data['images'] as $item)
                    <div class="flex justify-end items-end">
                        @include('page-builder.partials.image', ['image' => $item['image'], 'role' => 'photo', 'frame' => 'ml-auto w-72 h-72'])
                    </div>
                    @endforeach
                    </div>
            </div>
            @endif
        </div>
    </div>
</div>
