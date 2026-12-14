<div class="overflow-x-clip">
    <div class="pb-container">
        <h1 class="pb-title text-(--b-heading) text-center mb-6">{{ $data['title'] }}</h1>
        <div class="flex flex-wrap justify-center gap-3 mb-16">
            @if ($elements['subtitle'] && filled($data['subtitle']))
            <p class="pb-lead text-(--b-heading)">{{ $data['subtitle'] }}</p>
            @endif
            <x-pb::button :pb="$pb" :button="$data['button']" class="pb-link inline-flex items-center gap-2 transition duration-200"><x-slot:after><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewbox="0 0 20 20" fill="none"><path d="M6.875 3.75L13.125 10L6.875 16.25" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg></x-slot:after></x-pb::button>
        </div>
        <div class="pb-container">
            @foreach ($data['questions'] as $item)
            <div class="w-full py-6 border-t border-b border-(--b-text)/10">
                <div class="flex items-center justify-between gap-4">
                    <p class="pb-heading text-(--b-heading) text-left">{{ $item['question'] }}</p>
                    <div class="rounded-full bg-(--b-accent) border border-(--b-text)/10 p-2 w-10 h-10 flex items-center justify-center">
                        <span class="inline-block transform">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewbox="0 0 20 20" fill="none">
                                <path d="M16.25 6.875L10 13.125L3.75 6.875" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                        </span>
                    </div>
                </div>
                <div class="duration-500">
                    <p class="text-(--b-heading) text-left mt-5">{{ $item['answer'] }}</p>
                </div>
            </div>
            @endforeach
            </div>
    </div>
</div>
