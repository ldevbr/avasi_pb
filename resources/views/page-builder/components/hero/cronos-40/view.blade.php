<div class="bg-no-repeat bg-center bg-cover overflow-x-clip">
    <div class="container mx-auto px-4 mt-12">
        @if ($elements['badge'] && filled($data['badge']))
        <p class="text-(--b-accent)/60 text-sm text-center mb-2">{{ $data['badge'] }}</p>
        @endif
        <h1 class="text-center text-(--b-heading) text-5xl lg:text-6xl font-bold max-w-sm lg:max-w-lg mx-auto mb-12">{{ $data['title'] }} <span class="text-(--b-accent)">{{ $data['title_highlight'] }}</span> {{ $data['title_end'] }}</h1>
        <div class="flex justify-center flex-wrap gap-4 mb-20">
            @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn px-6 py-3 w-full sm:w-auto text-center text-sm font-bold'])
            @if ($elements['secondary_button'])
            @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary px-6 py-3 w-full sm:w-auto text-center text-sm font-bold'])
            @endif
        </div>
        <div class="flex justify-center">
            <span class="text-center inline-block">
                <div class="inline-block">
                    <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" viewbox="0 0 64 64" fill="none">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M5.33325 32C5.33325 46.7276 17.2723 58.6667 31.9999 58.6667C46.7275 58.6667 58.6666 46.7276 58.6666 32C58.6666 17.2724 46.7275 5.33331 31.9999 5.33331C17.2723 5.33331 5.33325 17.2724 5.33325 32ZM55.9999 32C55.9999 45.2548 45.2548 56 31.9999 56C18.7451 56 7.99992 45.2548 7.99992 32C7.99992 18.7451 18.7451 7.99998 31.9999 7.99998C45.2548 7.99998 55.9999 18.7451 55.9999 32ZM21.3333 23.5146C21.3333 22.6314 21.5769 21.7653 22.0375 21.0116C23.4198 18.7496 26.3742 18.0365 28.6362 19.4188L43.2661 28.3593C43.8437 28.7123 44.329 29.1976 44.6819 29.7751C45.9107 31.7858 45.2768 34.4119 43.2661 35.6406L28.6362 44.5811C27.8826 45.0417 27.0165 45.2854 26.1333 45.2854C23.4823 45.2854 21.3333 43.1363 21.3333 40.4854V23.5146ZM23.9999 40.4854V23.5146C23.9999 23.122 24.1082 22.7371 24.3129 22.4021C24.9273 21.3968 26.2403 21.0799 27.2457 21.6942L41.8756 30.6347C42.0922 30.7671 42.2741 30.9491 42.4065 31.1657C42.8673 31.9197 42.6296 32.9044 41.8756 33.3652L27.2457 42.3057C26.9107 42.5104 26.5258 42.6187 26.1333 42.6187C24.955 42.6187 23.9999 41.6636 23.9999 40.4854Z" fill="white"></path>
                    </svg>
                </div>
                @if ($elements['note'] && filled($data['note']))
                <p class="text-lg text-(--b-heading)">{{ $data['note'] }}</p>
                @endif
            </span>
        </div>
    </div>
</div>
