<div class="overflow-x-clip">
    <div class="pb-container">
        <h2 class="pb-title mb-24 text-center text-(--b-heading)">{{ $data['title'] }}</h2>
        <div class="flex flex-wrap -m-2.5">
            @foreach ($data['questions'] as $item)
            <div class="w-full md:w-1/2 p-2.5">
                <div class="pb-card p-12 h-full border border-(--b-text)/20">
                    <div class="flex flex-col justify-between h-full">
                        <h3 class="pb-heading mb-16 text-(--b-heading)">{{ $item['question'] }}</h3>
                        <p class="text-(--b-text)">{{ $item['answer'] }}</p>
                    </div>
                </div>
            </div>
            @endforeach
            </div>
        <div class="flex justify-center mt-16">
            @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn'])
        </div>
    </div>
</div>
