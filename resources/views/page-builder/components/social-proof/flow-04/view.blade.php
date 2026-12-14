<div class="overflow-hidden overflow-x-clip">
        <div class="pb-container">
            <div class="max-w-sm lg:max-w-md mx-auto text-center mb-16">
                <h2 class="pb-title text-(--b-heading)">{{ $data['title'] }}</h2>
            </div>
            <div class="flex justify-center -mb-2 -mx-2">
                @foreach ($data['logos'] as $item)
                <div class="shrink-0 w-2/5 sm:w-1/2 px-2 mb-2">
                    <div class="pb-card flex h-20 px-6 lg:px-12 items-center justify-center bg-(--b-heading)/25">
                        @include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'block h-10 w-32'])
                    </div>
                </div>
                @endforeach
                </div>
        </div>
    </div>
