<div class="overflow-x-clip">
    <div class="container mx-auto px-4">
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="text-center text-(--b-heading) mb-10">{{ $data['subtitle'] }}</p>
        @endif
        @foreach ($data['logos'] as $item)
        <div class="flex flex-wrap -m-4 mb-5 lg:mb-10">
            <div class="w-full sm:w-1/2 lg:w-1/4 p-4">
                @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => 'h-8 mx-auto', 'placeholderClass' => 'h-8 mx-auto w-28'])
            </div>
            <div class="w-full sm:w-1/2 lg:w-1/4 p-4">
                @include('page-builder.partials.image', ['image' => $item['logo_2'], 'class' => 'h-8 mx-auto', 'placeholderClass' => 'h-8 mx-auto w-28'])
            </div>
            <div class="w-full sm:w-1/2 lg:w-1/4 p-4">
                @include('page-builder.partials.image', ['image' => $item['logo_3'], 'class' => 'h-8 mx-auto', 'placeholderClass' => 'h-8 mx-auto w-28'])
            </div>
            <div class="w-full sm:w-1/2 lg:w-1/4 p-4">
                @include('page-builder.partials.image', ['image' => $item['logo_4'], 'class' => 'h-8 mx-auto', 'placeholderClass' => 'h-8 mx-auto w-28'])
            </div>
        </div>
        @endforeach
        </div>
</div>
