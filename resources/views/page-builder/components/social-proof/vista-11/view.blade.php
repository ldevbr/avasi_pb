<div class="overflow-x-clip">
    <div class="pb-container">
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="pb-lead text-center text-(--b-heading) mb-10">{{ $data['subtitle'] }}</p>
        @endif
        @foreach ($data['logos'] as $item)
        <div class="flex flex-wrap -m-4 mb-5 lg:mb-10">
            <div class="w-full sm:w-1/2 lg:w-1/4 p-4">
                @include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'h-8 mx-auto w-32'])
            </div>
            <div class="w-full sm:w-1/2 lg:w-1/4 p-4">
                @include('page-builder.partials.image', ['image' => $item['logo_2'], 'role' => 'logo', 'frame' => 'h-8 mx-auto w-32'])
            </div>
            <div class="w-full sm:w-1/2 lg:w-1/4 p-4">
                @include('page-builder.partials.image', ['image' => $item['logo_3'], 'role' => 'logo', 'frame' => 'h-8 mx-auto w-32'])
            </div>
            <div class="w-full sm:w-1/2 lg:w-1/4 p-4">
                @include('page-builder.partials.image', ['image' => $item['logo_4'], 'role' => 'logo', 'frame' => 'h-8 mx-auto w-32'])
            </div>
        </div>
        @endforeach
        </div>
</div>
