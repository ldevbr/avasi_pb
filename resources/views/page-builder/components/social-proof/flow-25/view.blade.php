<div class="overflow-x-clip">
        <div class="pb-container">
            @if ($elements['subtitle'] && filled($data['subtitle']))
            <div class="text-center mb-16">
                <span class="pb-lead text-(--b-heading)">{{ $data['subtitle'] }}</span>
            </div>
            @endif
            <div class="md:max-w-4xl mx-auto xl:max-w-none">
                <div class="flex flex-wrap justify-between -mx-4 lg:-mx-6 xl:-mx-10 -mb-6">
                    @foreach ($data['logos'] as $item)
                    <div class="w-1/3 md:w-1/6 px-4 lg:px-6 xl:px-10 mb-6">
                        @include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'block mx-auto lg:w-full h-10 w-32'])
                    </div>
                    @endforeach
                    </div>
            </div>
        </div>
    </div>
