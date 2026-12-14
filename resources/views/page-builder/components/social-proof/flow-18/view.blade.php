<div class="overflow-x-clip">
        <div class="pb-container">
            <div class="flex flex-wrap items-center -mx-4">
                <div class="w-full lg:w-1/2 px-4 mb-10 lg:mb-0">
                    <div>
                        <h2 class="pb-title text-(--b-heading)">{{ $data['title'] }}</h2>
                    </div>
                </div>
                <div class="w-full lg:w-1/2 px-4">
                    <div class="flex flex-wrap justify-between -mb-2 -mx-2">
                        @foreach ($data['logos'] as $item)
                        <div class="w-1/2 px-2 mb-2">
                            <div class="pb-card flex h-14 px-12 items-center justify-center bg-(--b-surface)">
                                @include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'block h-10 w-32'])
                            </div>
                        </div>
                        @endforeach
                        </div>
                </div>
            </div>
        </div>
    </div>
