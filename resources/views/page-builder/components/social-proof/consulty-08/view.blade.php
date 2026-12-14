<div class="px-8 md:px-24 overflow-x-clip">
    <div class="rounded-2xl px-10 md:px-20 overflow-hidden">
        <div class="flex flex-wrap -m-4">
            <div class="w-full lg:w-1/2 p-4">
                <h2 class="pb-title max-w-md mb-36 lg:mb-0 text-(--b-heading)">{{ $data['title'] }}</h2>
            </div>
            <div class="w-full lg:w-1/2 p-4 relative">
                <div class="flex flex-wrap -m-4">
                    @foreach ($data['logos'] as $item)
                    <div class="w-full lg:w-1/2 p-4">
                        <div class="transform -translate-y-28">
                            <div class="pb-card bg-(--b-background) px-10 py-6 flex items-center justify-center mb-6 shrink-0">
                                @include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'h-11 w-32'])
                            </div>
                            <div class="pb-card bg-(--b-background) px-10 py-6 flex items-center justify-center mb-6 shrink-0">
                                @include('page-builder.partials.image', ['image' => $item['logo_2'], 'role' => 'logo', 'frame' => 'h-11 w-32'])
                            </div>
                            <div class="pb-card bg-(--b-background) px-10 py-6 flex items-center justify-center mb-6 shrink-0">
                                @include('page-builder.partials.image', ['image' => $item['logo_3'], 'role' => 'logo', 'frame' => 'h-11 w-32'])
                            </div>
                            <div class="pb-card bg-(--b-background) px-10 py-6 flex items-center justify-center mb-6 shrink-0">
                                @include('page-builder.partials.image', ['image' => $item['logo_4'], 'role' => 'logo', 'frame' => 'h-11 w-32'])
                            </div>
                            <div class="pb-card bg-(--b-background) px-10 py-6 flex items-center justify-center mb-6 shrink-0">
                                @include('page-builder.partials.image', ['image' => $item['logo_5'], 'role' => 'logo', 'frame' => 'h-11 w-32'])
                            </div>
                        </div>
                    </div>
                    @endforeach
                    </div>
            </div>
        </div>
    </div>
</div>
