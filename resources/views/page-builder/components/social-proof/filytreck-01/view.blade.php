<div class="overflow-x-clip">
    <div class="container mx-auto px-4">
        <div class="flex flex-wrap xl:items-center -m-8">
            <div class="w-full md:w-1/2 p-8">
                <h2 class="mb-10 font-heading text-4xl md:text-5xl font-bold text-(--b-heading)">{{ $data['title'] }}</h2>
                @if ($elements['subtitle'] && filled($data['subtitle']))
                <p class="mb-14 text-xl text-(--b-text) font-medium leading-normal">{{ $data['subtitle'] }}</p>
                @endif
                @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-flex justify-center items-center text-center h-18 py-8 px-10 font-semibold'])
            </div>
            <div class="w-full md:w-1/2 p-8">
                <div class="max-w-xl mx-auto">
                    <div class="flex flex-wrap justify-center -m-8">
                        @foreach ($data['logos'] as $item)
                        <div class="w-auto p-8">
                            <div class="p-8 flex justify-center items-center bg-(--b-heading)/5 rounded-2xl">
                                @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => '', 'placeholderClass' => 'h-8 w-28'])
                            </div>
                        </div>
                        @endforeach
                        </div>
                </div>
            </div>
        </div>
    </div>
</div>
