<div class="overflow-hidden overflow-x-clip">
        <div class="pb-container">
            <div class="flex mb-4 items-center">
                <svg width="8" height="8" viewbox="0 0 8 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="4" cy="4" r="4" fill="currentColor"></circle>
                </svg>
                @if ($elements['badge'] && filled($data['badge']))
                <span class="pb-eyebrow inline-block ml-2 text-(--b-heading)">{{ $data['badge'] }}</span>
                @endif
            </div>
            <h2 class="pb-title mb-12 text-(--b-heading)">{{ $data['title'] }}</h2>
<div class="border-t border-(--b-text)/25 pt-14">
                @foreach ($data['testimonials'] as $item)
                <div class="mb-16 pb-16 border-b border-(--b-text)/25">
                    <div class="flex flex-wrap -mx-4">
                        <div class="w-full md:w-4/12 lg:w-1/2 px-4 mb-10 md:mb-0">
                        </div>
                        <div class="w-full md:w-8/12 lg:w-1/2 px-4">
                            <div class="max-w-md lg:max-w-lg md:ml-auto">
                                <h4 class="pb-quote text-(--b-heading) mb-10">{{ $item['quote'] }}</h4>
                                <span class="pb-heading block text-(--b-heading)">{{ $item['name'] }}</span>
                                <span class="block text-(--b-heading) opacity-80">{{ $item['role'] }}</span>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
                </div>
        </div>
    </div>
