<div class="overflow-x-clip">
        <div class="container mx-auto px-4">
            <div class="text-center mb-20">
                <h2 class="font-heading text-6xl text-(--b-heading)">{{ $data['title'] }}</h2>
            </div>
            @if ($elements['items'] && filled($data['items']))
            <div class="max-w-sm md:max-w-6xl mx-auto">
                <div class="flex flex-wrap -mx-4">
                    @foreach ($data['items'] as $item)
                    <div class="w-full md:w-1/2 px-4 mb-8">
                        <div class="relative py-14 px-5 text-center bg-(--b-accent) rounded-2xl overflow-hidden">
                            <div class="relative">
                                <h5 class="text-2xl sm:text-3xl lg:text-4xl xl:text-5xl text-(--b-button-text) mb-4">{{ $item['title'] }}</h5>
                                <span class="text-base lg:text-lg text-(--b-button-text) opacity-80">{{ $item['text'] }}</span>
                            </div>
                        </div>
                    </div>
                    @endforeach
                    </div>
            </div>
            @endif
        </div>
    </div>
