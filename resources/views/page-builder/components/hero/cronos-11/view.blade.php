<div class="overflow-x-clip">
    <div class="mb-80 relative">
        <div class="container mx-auto p-4 mt-8 pb-12">
            <h1 class="text-center text-(--b-button-text) text-5xl lg:text-6xl font-bold max-w-xl lg:max-w-4xl mx-auto mb-6">{{ $data['title'] }} <span class="text-(--b-button-text)">{{ $data['title_highlight'] }}</span> {{ $data['title_end'] }}</h1>
            @if ($elements['subtitle'] && filled($data['subtitle']))
            <p class="text-center text-(--b-button-text) mb-12 max-w-xl mx-auto">{{ $data['subtitle'] }}</p>
            @endif
            <div class="flex flex-wrap justify-center -m-2 mb-20">
                <div class="p-2 w-full sm:w-auto">
                    @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn px-6 py-3 text-sm block text-center font-bold'])
                </div>
                @if ($elements['secondary_button'])
                <div class="p-2 w-full sm:w-auto">
                    @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn px-6 py-3 text-sm block text-center font-bold'])
                </div>
                @endif
            </div>
        </div>
        <div class="max-w-4xl mx-auto relative">
            <div class="absolute left-0 right-0 flex">
                <div class="relative w-full">
                    @if ($elements['image'])
                    @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'mt-4 w-full object-cover', 'placeholderClass' => 'mt-4 w-full object-cover aspect-[4/3]'])
                    @endif
                    <span class="absolute left-1/2 top-1/2 z-10 transform -translate-x-1/2 -translate-y-1/2">
                      <svg width="74" height="74" viewbox="0 0 74 74" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M0.333313 37C0.333313 57.2504 16.7495 73.6667 37 73.6667C57.2504 73.6667 73.6666 57.2504 73.6666 37C73.6666 16.7496 57.2504 0.333328 37 0.333328C16.7495 0.333328 0.333313 16.7496 0.333313 37ZM70 37C70 55.2254 55.2254 70 37 70C18.7746 70 3.99999 55.2254 3.99999 37C3.99999 18.7746 18.7746 4 37 4C55.2254 4 70 18.7746 70 37ZM22.3333 25.3326C22.3333 24.1181 22.6684 22.9272 23.3017 21.891C25.2024 18.7807 29.2646 17.8002 32.3749 19.7009L52.491 31.9941C53.2851 32.4794 53.9524 33.1467 54.4377 33.9408C56.1273 36.7055 55.2557 40.3164 52.491 42.0059L32.3749 54.2991C31.3386 54.9323 30.1477 55.2674 28.9333 55.2674C25.2882 55.2674 22.3333 52.3125 22.3333 48.6674V25.3326ZM26 48.6674V25.3325C26 24.7928 26.1489 24.2635 26.4304 23.803C27.2751 22.4206 29.0806 21.9848 30.4629 22.8296L50.579 35.1228C50.8768 35.3047 51.127 35.555 51.309 35.8528C51.9426 36.8895 51.6158 38.2436 50.579 38.8772L30.4629 51.1704C30.0023 51.4518 29.4731 51.6007 28.9333 51.6007C27.3133 51.6007 26 50.2874 26 48.6674Z" fill="white"></path>
                      </svg>
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>
