<div class="overflow-x-clip">
        <div class="container mx-auto px-4">
            <div class="flex flex-wrap -mx-4">
                @if ($elements['subtitle'] && filled($data['subtitle']))
                <div class="w-full lg:w-1/3 px-4 mb-10 lg:mb-0">
                    <div>
                        <span class="font-medium text-(--b-heading)">{{ $data['subtitle'] }}</span>
                    </div>
                </div>
                @endif
                <div class="w-full lg:w-2/3 px-4">
                    <div class="flex flex-wrap justify-between -mx-4">
                        @foreach ($data['logos'] as $item)
                        <div class="w-1/2 sm:w-1/4 lg:w-1/5 px-4 mb-6 sm:mb-0">
                            @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => 'block lg:w-full', 'placeholderClass' => 'block lg:w-full h-8 w-28'])
                        </div>
                        @endforeach
                        </div>
                </div>
            </div>
        </div>
    </div>
