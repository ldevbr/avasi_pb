<div class="overflow-x-clip">
        <div class="container mx-auto px-4">
            <div class="flex flex-wrap items-center -mx-4">
                <div class="w-full lg:w-1/2 px-4 mb-10 lg:mb-0">
                    <div>
                        <h4 class="font-heading text-4xl md:text-5xl text-(--b-heading)">{{ $data['title'] }}</h4>
                    </div>
                </div>
                <div class="w-full lg:w-1/2 px-4">
                    <div class="flex flex-wrap justify-between -mb-2 -mx-2">
                        @foreach ($data['logos'] as $item)
                        <div class="w-1/2 px-2 mb-2">
                            <div class="flex h-14 px-12 items-center justify-center bg-(--b-surface) rounded-lg">
                                @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => 'block', 'placeholderClass' => 'block h-8 w-28'])
                            </div>
                        </div>
                        @endforeach
                        </div>
                </div>
            </div>
        </div>
    </div>
