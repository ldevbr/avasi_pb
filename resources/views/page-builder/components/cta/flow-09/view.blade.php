<div class="relative overflow-hidden overflow-x-clip">
        <div class="pb-container relative">
            <div class="max-w-md lg:max-w-none lg:w-2/5 mx-auto lg:mx-0">
                <h1 class="pb-title text-(--b-heading) mb-6">{{ $data['title'] }}</h1>
                @if ($elements['subtitle'] && filled($data['subtitle']))
                <p class="pb-lead text-(--b-heading) opacity-80 mb-10">{{ $data['subtitle'] }}</p>
                @endif
                @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn'])
            </div>
        </div>
        <div class="lg:hidden flex items-center mt-20 ml-auto w-1/2 bg-(--b-heading)/10">
            <div class="relative xl:h-full transform -translate-x-1/2 rounded-full overflow-hidden">
            </div>
        </div>
    </div>
