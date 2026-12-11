<div class="overflow-hidden overflow-x-clip">
        <div class="container mx-auto px-4">
            <div class="max-w-sm lg:max-w-md mx-auto text-center mb-16">
                <h4 class="font-heading text-4xl md:text-5xl text-(--b-heading)">{{ $data['title'] }}</h4>
            </div>
            <div class="flex justify-center -mb-2 -mx-2">
                @foreach ($data['logos'] as $item)
                <div class="shrink-0 w-2/5 sm:w-1/2 px-2 mb-2">
                    <div class="flex h-20 px-6 lg:px-12 items-center justify-center bg-(--b-heading)/25 rounded-lg">
                        @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => 'block', 'placeholderClass' => 'block h-8 w-28'])
                    </div>
                </div>
                @endforeach
                </div>
        </div>
    </div>
