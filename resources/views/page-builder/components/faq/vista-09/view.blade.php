<div class="overflow-x-clip">
    <div class="pb-container">
        <h1 class="pb-title text-(--b-heading) text-center mb-6">{{ $data['title'] }}</h1>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="pb-lead text-center text-(--b-text) mb-24">{{ $data['subtitle'] }}</p>
        @endif
        <div class="flex flex-wrap -mx-4 mb-16">
            @foreach ($data['questions'] as $item)
            <div class="w-full lg:w-1/2 px-4">
                <div class="py-12 border-t border-(--b-text)/10">
                    <p class="pb-heading text-(--b-heading) mb-2">{{ $item['question'] }}</p>
                    <p class="text-(--b-text) max-w-lg">{{ $item['answer'] }}</p>
                </div>
                <div class="py-12 border-t border-(--b-text)/10">
                    <p class="text-(--b-heading) mb-2">{{ $item['extra_text'] }}</p>
                    <p class="text-(--b-text) max-w-lg">{{ $item['extra_text_2'] }}</p>
                </div>
            </div>
            @endforeach
            </div>
        <div class="pb-card p-8 bg-(--b-accent) flex items-start justify-between flex-wrap gap-4">
            @if ($elements['items'] && filled($data['items']))
            <div>
                @foreach ($data['items'] as $item)
                <p class="text-(--b-heading) mb-2">{{ $item['text'] }}</p>
                @endforeach
                </div>
            @endif
            <div class="group relative inline-block p-0.5 font-semibold overflow-hidden rounded-full hover:shadow-none focus:shadow-none">
                <div class="relative z-50 flex items-center py-3 px-5 bg-(--b-accent) group-hover:bg-(--b-accent) group-focus:bg-(--b-accent) rounded-full transition duration-200">
                    @if ($elements['extra_text'] && filled($data['extra_text']))
                    <p class="mr-3 text-(--b-button-text)">{{ $data['extra_text'] }}</p>
                    @endif
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewbox="0 0 20 20" fill="none">
                        <path d="M6.875 3.75L13.125 10L6.875 16.25" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                </div>
            </div>
        </div>
    </div>
</div>
