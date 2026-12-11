<div class="overflow-x-clip">
        <div class="container mx-auto px-4">
            <div class="max-w-sm lg:max-w-md mx-auto text-center mb-16">
                <h4 class="font-heading text-4xl md:text-5xl text-(--b-heading)">{{ $data['title'] }}</h4>
            </div>
            <div class="md:max-w-xl mx-auto lg:max-w-none">
                <div class="flex flex-wrap justify-between -mb-2 -mx-2">
                    @foreach ($data['logos'] as $item)
                    <div class="w-1/2 md:w-1/4 px-2 mb-2">
                        <div class="flex h-14 px-6 lg:px-12 items-center justify-center bg-(--b-heading)/25 rounded-lg">
                            @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => 'block', 'placeholderClass' => 'block h-8 w-28'])
                        </div>
                    </div>
                    @endforeach
                    </div>
            </div>
        </div>
    </div>
