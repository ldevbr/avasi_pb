<div class="overflow-x-clip">
    <div class="pb-container">
        <h1 class="pb-title text-(--b-heading) mb-6">{{ $data['title'] }}</h1>
        <div class="flex flex-wrap gap-3 mb-16">
            @if ($elements['subtitle'] && filled($data['subtitle']))
            <p class="pb-lead text-(--b-heading)">{{ $data['subtitle'] }}</p>
            @endif
            <x-pb::button :pb="$pb" :button="$data['button']" class="pb-link inline-flex items-center gap-2 transition duration-200"><x-slot:after><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewbox="0 0 20 20" fill="none"><path d="M6.875 3.75L13.125 10L6.875 16.25" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg></x-slot:after></x-pb::button>
        </div>
        <div class="flex flex-wrap -mx-4">
            @foreach ($data['questions'] as $item)
            <div class="w-full lg:w-1/2 px-4">
                <div class="w-full py-6 border-t border-b border-(--b-text)/10">
                    <div class="flex items-center justify-between gap-4">
                        <p class="pb-heading text-(--b-heading) text-left">{{ $item['question'] }}</p>
                        <span class="inline-block transform">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewbox="0 0 24 24" fill="none">
                                <path d="M19.5 8.25L12 15.75L4.5 8.25" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                        </span>
                    </div>
                    <div class="duration-500">
                        <p class="text-(--b-heading) text-left mt-5 max-w-2xl">{{ $item['answer'] }}</p>
                    </div>
                </div>
                <div class="w-full py-6 border-b border-(--b-text)/10">
                    <div class="flex items-center justify-between gap-4">
                        <p class="text-(--b-heading) text-left">{{ $item['extra_text'] }}</p>
                        <span class="inline-block transform">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewbox="0 0 24 24" fill="none">
                                <path d="M19.5 8.25L12 15.75L4.5 8.25" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                        </span>
                    </div>
                    <div class="duration-500">
                        <p class="text-(--b-heading) text-left mt-5 max-w-2xl">{{ $item['extra_text_2'] }}</p>
                    </div>
                </div>
                <div class="w-full py-6 border-b border-(--b-text)/10">
                    <div class="flex items-center justify-between gap-4">
                        <p class="text-(--b-heading) text-left">{{ $item['extra_text_3'] }}</p>
                        <span class="inline-block transform">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewbox="0 0 24 24" fill="none">
                                <path d="M19.5 8.25L12 15.75L4.5 8.25" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                        </span>
                    </div>
                    <div class="duration-500">
                        <p class="text-(--b-heading) text-left mt-5 max-w-2xl">{{ $item['extra_text_4'] }}</p>
                    </div>
                </div>
                <div class="w-full py-6 lg:border-b border-(--b-text)/10">
                    <div class="flex items-center justify-between gap-4">
                        <p class="text-(--b-heading) text-left">{{ $item['extra_text_5'] }}</p>
                        <span class="inline-block transform">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewbox="0 0 24 24" fill="none">
                                <path d="M19.5 8.25L12 15.75L4.5 8.25" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                        </span>
                    </div>
                    <div class="duration-500">
                        <p class="text-(--b-heading) text-left mt-5 max-w-2xl">{{ $item['extra_text_6'] }}</p>
                    </div>
                </div>
            </div>
            @endforeach
            </div>
    </div>
</div>
