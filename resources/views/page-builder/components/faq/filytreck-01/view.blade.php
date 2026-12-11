<div class="overflow-x-clip">
    <div class="container mx-auto px-4">
        <div class="flex flex-wrap xl:items-center -m-8">
            @if ($elements['image'])
            <div class="w-full md:w-1/2 p-8">
                @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'w-full h-full object-cover rounded-3xl', 'placeholderClass' => 'w-full h-full object-cover rounded-3xl'])
            </div>
            @endif
            <div class="w-full md:w-1/2 p-8">
                <div class="max-w-xl mx-auto">
                    <h2 class="mb-10 font-heading text-4xl md:text-5xl font-bold text-(--b-heading)">{{ $data['title'] }}</h2>
                    @if ($elements['subtitle'] && filled($data['subtitle']))
                    <p class="pb-10 mb-10 text-xl text-(--b-text) font-medium leading-relaxed border-b border-(--b-text)/20">{{ $data['subtitle'] }}</p>
                    @endif
                    @foreach ($data['questions'] as $item)
                    <div class="mb-11 block cursor-pointer">
                        <div class="flex flex-wrap items-center justify-between -m-2">
                            <div class="flex-1 p-2">
                                <h3 class="font-heading text-xl text-(--b-text) font-bold transition duration-200">{{ $item['question'] }}</h3>
                            </div>
                            <div class="w-auto p-2">
                                <span class="inline-block transform">
                                    <svg width="14" height="8" viewbox="0 0 14 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M7.00003 0.499967C7.26264 0.49951 7.52275 0.550956 7.76541 0.65135C8.00808 0.751745 8.22851 0.899107 8.41403 1.08497L13.707 6.37897L12.293 7.79297L7.00003 2.49997L1.70703 7.79297L0.293031 6.37897L5.58603 1.08597C5.77148 0.899927 5.99187 0.75238 6.23453 0.651813C6.4772 0.551246 6.73735 0.499641 7.00003 0.499967Z" fill="currentColor"></path>
                                    </svg>
                                </span>
                            </div>
                        </div>
                        <div class="overflow-hidden h-0 duration-500">
                            <p class="mt-2 font-medium">{{ $item['answer'] }}</p>
                        </div>
                    </div>
                    @endforeach
                    </div>
            </div>
        </div>
    </div>
</div>
