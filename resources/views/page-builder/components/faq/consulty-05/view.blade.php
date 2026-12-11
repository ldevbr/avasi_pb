<div class="overflow-x-clip">
    <div class="container mx-auto px-4">
        <h1 class="font-heading tracking-tight text-center text-4xl md:text-6xl font-medium mb-12 text-(--b-heading)">{{ $data['title'] }}</h1>
        <div class="bg-(--b-surface) rounded-2xl p-8 md:p-16 mb-12">
            @foreach ($data['questions'] as $item)
            <div class="pb-8 border-b border-(--b-text)/20 mb-8 cursor-pointer">
                <div class="flex items-center justify-between gap-4">
                    <p class="tracking-tight text-xl font-semibold">{{ $item['question'] }}</p>
                    <div class="hidden bg-(--b-background) hover:bg-(--b-accent) text-(--b-heading) hover:text-(--b-background) transition duration-200 focus:bg-(--b-accent) focus:ring-4 focus:ring-(--b-accent)/30 w-8 h-8 flex items-center justify-center rounded-full">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewbox="0 0 16 16" fill="none">
                            <path d="M12 8H4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                        </svg>
                    </div>
                    <div class="bg-(--b-background) hover:bg-(--b-accent) text-(--b-heading) hover:text-(--b-background) transition duration-200 focus:bg-(--b-accent) focus:ring-4 focus:ring-(--b-accent)/30 w-8 h-8 flex items-center justify-center rounded-full">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewbox="0 0 16 16" fill="none">
                            <path d="M8 4V8M8 8V12M8 8H12M8 8L4 8" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                        </svg>
                    </div>
                </div>
                <div class="overflow-hidden transition-all h-0 duration-500">
                    <p class="tracking-tight text-(--b-text) max-w-3xl mt-4">{{ $item['answer'] }}</p>
                </div>
            </div>
            @endforeach
            </div>
        <p class="tracking-tight text-center font-medium">
            @if ($elements['subtitle'] && filled($data['subtitle']))
            <span>{{ $data['subtitle'] }}</span>
            @endif
            @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'text-(--b-accent) hover:text-(--b-accent) transition duration-200'])
        </p>
    </div>
</div>
