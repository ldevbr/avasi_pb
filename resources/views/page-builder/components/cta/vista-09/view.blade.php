<div class="relative overflow-hidden overflow-x-clip">
    <div class="pb-container">
        <h1 class="pb-title text-(--b-heading) text-center mb-10">{{ $data['title'] }}</h1>
        <div class="relative z-50 flex items-center justify-center flex-wrap gap-8">
            <div class="group relative inline-block p-0.5 font-semibold overflow-hidden rounded-full">
                <div class="relative z-50 flex items-center py-3 px-5 bg-(--b-heading) group-hover:bg-(--b-heading) group-focus:bg-(--b-heading) rounded-full transition duration-200 text-(--b-background)">
                    @if ($elements['subtitle'] && filled($data['subtitle']))
                    <p class="pb-lead mr-3 text-(--b-accent) group-hover:text-(--b-accent) group-focus:text-(--b-accent)">{{ $data['subtitle'] }}</p>
                    @endif
                    <svg xmlns="http://www.w3.org/2000/svg" width="21" height="20" viewbox="0 0 21 20" fill="none">
                        <path d="M7.375 3.75L13.625 10L7.375 16.25" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                </div>
            </div>
            @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-link inline-block transition duration-200'])
        </div>
    </div>
</div>
