<div class="overflow-x-clip">
    <div class="container mx-auto px-4">
        <div class="flex flex-wrap items-center -m-4">
            <div class="w-full lg:w-1/2 p-4">
                <div class="max-w-lg">
                    <h1 class="font-heading text-4xl lg:text-5xl max-w-sm lg:max-w-xl font-bold mb-6 text-(--b-heading)">{{ $data['title'] }}</h1>
                    @if ($elements['subtitle'] && filled($data['subtitle']))
                    <p class="text-(--b-text) max-w-md">{{ $data['subtitle'] }}</p>
                    @endif
                </div>
            </div>
            <div class="w-full lg:w-1/2 p-4">
                <div class="flex flex-wrap -m-4">
                    @foreach ($data['logos'] as $item)
                    <div class="w-full md:w-1/2 lg:w-1/3 p-4">
                        <div class="px-8 py-14 bg-(--b-surface)">
                            @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => 'mx-auto block h-8', 'placeholderClass' => 'mx-auto block h-8 w-28'])
                        </div>
                    </div>
                    @endforeach
                    </div>
            </div>
        </div>
    </div>
</div>
