<div class="overflow-x-clip">
    <div class="container mx-auto px-4">
        <h2 class="mb-24 font-heading text-4xl md:text-5xl font-bold text-center text-(--b-heading)">{{ $data['title'] }}</h2>
        <div class="flex flex-wrap -m-2.5">
            @foreach ($data['questions'] as $item)
            <div class="w-full md:w-1/2 p-2.5">
                <div class="p-12 h-full bg-(--b-heading)/5 rounded-3xl">
                    <div class="flex flex-col justify-between h-full">
                        <h3 class="mb-16 font-heading text-2xl font-bold text-(--b-background)/50">{{ $item['question'] }}</h3>
                        <p class="text-(--b-background) font-medium leading-relaxed">{{ $item['answer'] }}</p>
                    </div>
                </div>
            </div>
            @endforeach
            </div>
        <div class="flex justify-center mt-16">
            @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-flex justify-center items-center text-center h-18 py-8 px-10 font-semibold'])
        </div>
    </div>
</div>
