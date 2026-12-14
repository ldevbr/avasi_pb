<div class="overflow-x-clip">
        <div class="pb-container">
            <div class="max-w-sm lg:max-w-md mx-auto text-center mb-16">
                <h2 class="pb-title text-(--b-heading)">{{ $data['title'] }}</h2>
            </div>
            <div class="md:max-w-xl mx-auto lg:max-w-none">
                <div class="flex flex-wrap justify-between -mb-2 -mx-2">
                    @foreach ($data['logos'] as $item)
                    <div class="w-1/2 md:w-1/4 px-2 mb-2">
                        <div class="pb-card flex h-14 px-6 lg:px-12 items-center justify-center bg-(--b-heading)/25">
                            @include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'block h-10 w-32'])
                        </div>
                    </div>
                    @endforeach
                    </div>
            </div>
        </div>
    </div>
