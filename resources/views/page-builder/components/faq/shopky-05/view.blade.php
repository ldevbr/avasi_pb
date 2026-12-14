<div class="overflow-x-clip">
    <div class="pb-container">
        <div class="max-w-xl mx-auto text-center">
            @if ($elements['badge'] && filled($data['badge']))
            <span class="pb-eyebrow pb-card inline-block mb-3 py-1 px-5 bg-(--b-accent)">{{ $data['badge'] }}</span>
            @endif
            <h2 class="pb-title mb-4 text-(--b-heading)">{{ $data['title'] }}</h2>
            @if ($elements['subtitle'] && filled($data['subtitle']))
            <p class="pb-lead mb-16 text-(--b-text) max-w-md mx-auto">{{ $data['subtitle'] }}</p>
            @endif
        </div>
        @foreach ($data['questions'] as $item)
        <div class="flex flex-wrap -m-2 mb-8">
            <div class="w-full md:w-1/2 lg:w-1/3 p-2">
                <div class="pb-card p-10 h-full text-center border border-(--b-text)/20">
                    <h6 class="pb-heading mb-4 text-(--b-heading)">{{ $item['question'] }}</h6>
                    <p class="mb-4 text-(--b-text)">{{ $item['extra_text'] }}</p>
                    @include('page-builder.partials.button', ['button' => $item['button'], 'class' => 'pb-btn-secondary'])
                </div>
            </div>
            <div class="w-full md:w-1/2 lg:w-1/3 p-2">
                <div class="pb-card p-10 h-full text-center border border-(--b-text)/20">
                    <h6 class="mb-4 text-(--b-heading)">{{ $item['extra_text_2'] }}</h6>
                    <p class="mb-4 text-(--b-text)">{{ $item['answer'] }}</p>
                    @include('page-builder.partials.button', ['button' => $item['button_2'], 'class' => 'pb-btn-secondary'])
                </div>
            </div>
            <div class="w-full lg:w-1/3 p-2">
                <div class="pb-card p-10 h-full text-center border border-(--b-text)/20">
                    <h6 class="mb-4 text-(--b-heading)">{{ $item['extra_text_3'] }}</h6>
                    <p class="mb-4 text-(--b-text)">{{ $item['extra_text_4'] }}</p>
                    @include('page-builder.partials.button', ['button' => $item['button_3'], 'class' => 'pb-btn-secondary'])
                </div>
            </div>
        </div>
        @endforeach
        </div>
</div>
