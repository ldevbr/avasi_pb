<div class="px-8 md:px-24 overflow-x-clip">
    <div class="rounded-2xl px-10 md:px-20 overflow-hidden">
        <div class="flex flex-wrap -m-4">
            <div class="w-full lg:w-1/2 p-4">
                <p class="tracking-tight text-3xl md:text-4xl font-medium max-w-md mb-36 lg:mb-0">{{ $data['title'] }}</p>
            </div>
            <div class="w-full lg:w-1/2 p-4 relative">
                <div class="flex flex-wrap -m-4">
                    @foreach ($data['logos'] as $item)
                    <div class="w-full lg:w-1/2 p-4">
                        <div class="transform -translate-y-28">
                            <div class="bg-(--b-background) rounded-lg px-10 py-6 flex items-center justify-center mb-6 shrink-0">
                                @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => 'h-11', 'placeholderClass' => 'h-11 h-8 w-28'])
                            </div>
                            <div class="bg-(--b-background) rounded-lg px-10 py-6 flex items-center justify-center mb-6 shrink-0">
                                @include('page-builder.partials.image', ['image' => $item['logo_2'], 'class' => 'h-11', 'placeholderClass' => 'h-11 h-8 w-28'])
                            </div>
                            <div class="bg-(--b-background) rounded-lg px-10 py-6 flex items-center justify-center mb-6 shrink-0">
                                @include('page-builder.partials.image', ['image' => $item['logo_3'], 'class' => 'h-11', 'placeholderClass' => 'h-11 h-8 w-28'])
                            </div>
                            <div class="bg-(--b-background) rounded-lg px-10 py-6 flex items-center justify-center mb-6 shrink-0">
                                @include('page-builder.partials.image', ['image' => $item['logo_4'], 'class' => 'h-11', 'placeholderClass' => 'h-11 h-8 w-28'])
                            </div>
                            <div class="bg-(--b-background) rounded-lg px-10 py-6 flex items-center justify-center mb-6 shrink-0">
                                @include('page-builder.partials.image', ['image' => $item['logo_5'], 'class' => 'h-11', 'placeholderClass' => 'h-11 h-8 w-28'])
                            </div>
                        </div>
                    </div>
                    @endforeach
                    </div>
            </div>
        </div>
    </div>
</div>
