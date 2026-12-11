<div class="overflow-x-clip">
    <div class="container mx-auto px-4">
        <div class="max-w-xl mx-auto text-center">
            @if ($elements['badge'] && filled($data['badge']))
            <span class="inline-block mb-3 py-1 px-5 text-xs bg-(--b-accent) rounded-4xl">{{ $data['badge'] }}</span>
            @endif
            <h4 class="font-heading mb-4 text-6xl text-(--b-heading)">{{ $data['title'] }}</h4>
            @if ($elements['subtitle'] && filled($data['subtitle']))
            <p class="mb-16 text-sm text-(--b-text) font-semibold max-w-md mx-auto">{{ $data['subtitle'] }}</p>
            @endif
        </div>
        @foreach ($data['questions'] as $item)
        <div class="flex flex-wrap -m-2 mb-8">
            <div class="w-full md:w-1/2 lg:w-1/3 p-2">
                <div class="p-10 h-full text-center border border-(--b-text)/20 rounded-xl">
                    <h6 class="font-heading mb-4 text-3xl text-(--b-heading)">{{ $item['question'] }}</h6>
                    <p class="mb-4 text-(--b-text) font-semibold">{{ $item['extra_text'] }}</p>
                    @include('page-builder.partials.button', ['button' => $item['button'], 'class' => 'pb-btn-secondary inline-block px-4 py-2 text-xs font-semibold border'])
                </div>
            </div>
            <div class="w-full md:w-1/2 lg:w-1/3 p-2">
                <div class="p-10 h-full text-center border border-(--b-text)/20 rounded-xl">
                    <h6 class="font-heading mb-4 text-3xl text-(--b-heading)">{{ $item['extra_text_2'] }}</h6>
                    <p class="mb-4 text-(--b-text) font-semibold">{{ $item['answer'] }}</p>
                    @include('page-builder.partials.button', ['button' => $item['button_2'], 'class' => 'pb-btn-secondary inline-block px-4 py-2 text-xs font-semibold border'])
                </div>
            </div>
            <div class="w-full lg:w-1/3 p-2">
                <div class="p-10 h-full text-center border border-(--b-text)/20 rounded-xl">
                    <h6 class="font-heading mb-4 text-3xl text-(--b-heading)">{{ $item['extra_text_3'] }}</h6>
                    <p class="mb-4 text-(--b-text) font-semibold">{{ $item['extra_text_4'] }}</p>
                    @include('page-builder.partials.button', ['button' => $item['button_3'], 'class' => 'pb-btn-secondary inline-block px-4 py-2 text-xs font-semibold border'])
                </div>
            </div>
        </div>
        @endforeach
        </div>
</div>
