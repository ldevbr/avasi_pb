<div class="overflow-x-clip">
    <div class="container mx-auto px-4">
        <h2 class="mb-10 font-heading text-4xl md:text-5xl text-(--b-heading) text-center font-bold">{{ $data['title'] }}</h2>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="mb-18 text-xl text-(--b-text) font-medium text-center">{{ $data['subtitle'] }}</p>
        @endif
        <div class="max-w-5xl mx-auto">
            <div class="flex flex-wrap -m-3">
                @foreach ($data['benefits'] as $item)
                <div class="w-full md:w-1/2 p-3">
                    <div class="relative p-px bg-gradient-white rounded-3xl overflow-hidden">
                        <div class="relative">
                            <div class="relative py-14 px-10 h-full">
                                <div class="flex flex-wrap items-center -m-2.5 mb-8">
                                    <div class="w-auto p-2.5">
                                        <div class="flex items-center justify-center w-14 h-14 bg-(--b-accent) rounded-xl">
                                            @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'h-6', 'placeholderClass' => 'h-6 w-full'])
                                        </div>
                                    </div>
                                    <div class="flex-1 p-2.5">
                                        <h3 class="font-heading text-xl text-(--b-heading) font-bold leading-snug">{{ $item['title'] }}</h3>
                                    </div>
                                </div>
                                <p class="font-medium text-(--b-text) leading-relaxed">{{ $item['text'] }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
                </div>
            <div class="flex justify-center mt-16">
                @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary inline-flex justify-center items-center text-center h-18 p-8 px-10 font-semibold border'])
            </div>
        </div>
    </div>
</div>
