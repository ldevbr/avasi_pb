<div class="overflow-x-clip">
        <div class="pb-container">
            <div class="text-center mb-20">
                <h2 class="pb-title text-(--b-heading)">{{ $data['title'] }}</h2>
            </div>
            @if ($elements['items'] && filled($data['items']))
            <div class="pb-container max-w-sm">
                <div class="flex flex-wrap -mx-4">
                    @foreach ($data['items'] as $item)
                    <div class="w-full md:w-1/2 px-4 mb-8">
                        <div class="pb-card relative py-14 px-5 text-center bg-(--b-heading)/10 overflow-hidden">
                            <div class="relative">
                                <h5 class="pb-heading mb-4 text-(--b-heading)">{{ $item['title'] }}</h5>
                                <span>{{ $item['text'] }}</span>
                            </div>
                        </div>
                    </div>
                    @endforeach
                    </div>
            </div>
            @endif
        </div>
    </div>
