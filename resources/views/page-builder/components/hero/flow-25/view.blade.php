<div class="relative overflow-x-clip">
        <div class="relative">
            <div class="pb-container relative">
                <div class="max-w-lg xl:max-w-xl mx-auto text-center">
                    <h1 class="pb-display text-(--b-heading) mb-8">{{ $data['title'] }}</h1>
                    @if ($elements['subtitle'] && filled($data['subtitle']))
                    <p class="pb-lead max-w-md xl:max-w-none text-(--b-heading) opacity-80 mb-10">{{ $data['subtitle'] }}</p>
                    @endif
                    @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn'])
                </div>
            </div>
        </div>
    </div>
