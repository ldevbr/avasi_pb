<div class="relative overflow-x-clip">
        <div class="relative">
            <div class="container mx-auto px-4 relative">
                <div class="max-w-lg xl:max-w-xl mx-auto text-center">
                    <h1 class="font-heading text-5xl sm:text-7xl xl:text-8xl tracking-tight mb-8 text-(--b-heading)">{{ $data['title'] }}</h1>
                    @if ($elements['subtitle'] && filled($data['subtitle']))
                    <p class="max-w-md xl:max-w-none text-lg text-(--b-text) mb-10">{{ $data['subtitle'] }}</p>
                    @endif
                    @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-flex py-4 px-6 mb-3 sm:mb-0 sm:mr-4 items-center justify-center text-lg font-medium border'])
                </div>
            </div>
        </div>
    </div>
