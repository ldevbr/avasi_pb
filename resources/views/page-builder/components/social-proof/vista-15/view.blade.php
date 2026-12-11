<div class="overflow-x-clip">
    <div class="container mx-auto px-4">
        <div class="flex flex-wrap -m-4">
            @if ($elements['subtitle'] && filled($data['subtitle']))
            <div class="w-full sm:w-1/2 lg:w-1/3 p-4">
                <p class="font-heading text-(--b-heading) text-2xl font-bold max-w-md">{{ $data['subtitle'] }}</p>
            </div>
            @endif
            <div class="w-full sm:w-1/2 lg:w-2/3 p-4">
                <div class="flex flex-wrap -m-4">
                    @foreach ($data['logos'] as $item)
                    <div class="w-full sm:w-1/2 lg:w-1/4 p-4">
                        @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => 'h-10 mx-auto opacity-30', 'placeholderClass' => 'h-10 mx-auto opacity-30 h-8 w-28'])
                    </div>
                    @endforeach
                    </div>
            </div>
        </div>
    </div>
</div>
