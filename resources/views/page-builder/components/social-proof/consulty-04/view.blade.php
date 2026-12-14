<div class="px-8 md:px-24 overflow-x-clip">
    <div class="flex flex-wrap -m-4">
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <div class="w-full lg:w-1/2 p-4">
            <p class="pb-lead text-(--b-heading) max-w-xs">{{ $data['subtitle'] }}</p>
        </div>
        @endif
        <div class="w-full lg:w-1/2 p-4">
            <div class="flex flex-wrap -m-4">
                @foreach ($data['logos'] as $item)
                <div class="w-full sm:w-1/2 lg:w-1/3 p-4">
                    @include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'h-12 mx-auto shrink-0 w-32'])
                </div>
                @endforeach
                </div>
        </div>
    </div>
</div>
