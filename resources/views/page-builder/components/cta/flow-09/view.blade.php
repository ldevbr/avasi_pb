<div class="relative overflow-hidden overflow-x-clip">
        <div class="container mx-auto px-4 relative">
            <div class="max-w-md lg:max-w-none lg:w-2/5 mx-auto lg:mx-0">
                <h1 class="font-heading text-5xl sm:text-6xl tracking-sm text-(--b-heading) mb-6">{{ $data['title'] }}</h1>
                @if ($elements['subtitle'] && filled($data['subtitle']))
                <p class="text-lg text-(--b-heading) opacity-80 mb-10">{{ $data['subtitle'] }}</p>
                @endif
                @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-flex py-4 px-6 items-center justify-center text-lg font-medium border'])
            </div>
        </div>
        <div class="lg:hidden flex items-center mt-20 ml-auto w-1/2 bg-(--b-accent)">
            <div class="relative xl:h-full transform -translate-x-1/2 rounded-full overflow-hidden">
            </div>
        </div>
    </div>
