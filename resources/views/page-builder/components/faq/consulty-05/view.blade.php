<div class="overflow-x-clip">
    <div class="pb-container">
        <h1 class="pb-title text-center mb-12 text-(--b-heading)">{{ $data['title'] }}</h1>
        <div class="pb-card bg-(--b-surface) p-8 md:p-16 mb-12">
            @foreach ($data['questions'] as $item)
            <div class="pb-8 border-b border-(--b-text)/20 mb-8 cursor-pointer">
                <div class="flex items-center justify-between gap-4">
                    <p class="pb-heading">{{ $item['question'] }}</p>
                    <div class="bg-(--b-background) hover:bg-(--b-accent) text-(--b-heading) hover:text-(--b-background) transition duration-200 focus:bg-(--b-accent) focus:ring-4 focus:ring-(--b-accent)/30 w-8 h-8 flex items-center justify-center rounded-full">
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
                <div class="transition-all duration-500">
                    <p class="text-(--b-text) max-w-3xl mt-4">{{ $item['answer'] }}</p>
                </div>
            </div>
            @endforeach
            </div>
        <p class="tracking-tight text-center font-medium">
            @if ($elements['subtitle'] && filled($data['subtitle']))
            <span class="pb-lead">{{ $data['subtitle'] }}</span>
            @endif
            @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-link transition duration-200'])
        </p>
    </div>
</div>
