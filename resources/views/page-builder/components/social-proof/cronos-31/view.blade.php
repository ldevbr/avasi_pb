<div class="relative overflow-x-clip">
    <div class="pb-container relative">
        <div class="flex flex-wrap items-center -m-4">
            <div class="w-full lg:w-1/2 p-4">
                <div class="max-w-lg">
                    <h1 class="pb-title max-w-sm lg:max-w-xl mb-6 text-(--b-heading)">{{ $data['title'] }}</h1>
                    @if ($elements['subtitle'] && filled($data['subtitle']))
                    <p class="pb-lead text-(--b-text) max-w-md">{{ $data['subtitle'] }}</p>
                    @endif
                </div>
            </div>
            <div class="w-full lg:w-1/2 p-4">
                @if ($elements['image'])
                <div class="ml-36">
                    <div class="flex justify-center items-center bg-(--b-surface) w-36 h-36">
                      @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'block mx-auto max-h-16 w-full aspect-[4/3] max-h-[40rem]'])
                    </div>
                </div>
                @endif
                <div class="flex">
                    <div>
                      @foreach ($data['logos'] as $item)
                      <div class="flex justify-center items-center w-36 h-36">
                        @include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'mx-auto h-10 w-32'])
                      </div>
                      @endforeach
                      </div>
                    @if ($elements['image_2'])
                    <div class="flex flex-1 bg-(--b-surface) justify-center items-center">
                      @include('page-builder.partials.image', ['image' => $data['image_2'], 'role' => 'photo', 'frame' => 'block mx-auto h-8 w-full'])
                    </div>
                    @endif
                </div>
                <div class="flex justify-end">
                    @foreach ($data['logos_2'] as $item)
                    <div class="flex justify-center items-center bg-(--b-surface) w-36 h-36">
                      @include('page-builder.partials.image', ['image' => $item['image'], 'role' => 'photo', 'frame' => 'block mx-auto h-6 w-full'])
                    </div>
                    @endforeach
                    </div>
            </div>
        </div>
    </div>
</div>
