<div class="overflow-x-clip">
    <div class="pb-container">
        <div class="flex flex-wrap -m-4">
            @if ($elements['subtitle'] && filled($data['subtitle']))
            <div class="w-full sm:w-1/2 lg:w-1/3 p-4">
                <p class="pb-lead text-(--b-heading) max-w-md">{{ $data['subtitle'] }}</p>
            </div>
            @endif
            <div class="w-full sm:w-1/2 lg:w-2/3 p-4">
                <div class="flex flex-wrap -m-4">
                    @foreach ($data['logos'] as $item)
                    <div class="w-full sm:w-1/2 lg:w-1/4 p-4">
                        @include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'h-10 mx-auto opacity-30 w-32'])
                    </div>
                    @endforeach
                    </div>
            </div>
        </div>
    </div>
</div>
