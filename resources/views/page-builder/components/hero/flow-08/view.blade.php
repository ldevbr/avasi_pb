<div class="relative overflow-x-clip">
        <div class="relative">
            <div class="pb-container relative">
                <div class="max-w-lg xl:max-w-xl mx-auto text-center">
                    <h1 class="pb-display mb-8 text-(--b-heading)">{{ $data['title'] }}</h1>
                    @if ($elements['subtitle'] && filled($data['subtitle']))
                    <p class="pb-lead max-w-md xl:max-w-none text-(--b-text) mb-10">{{ $data['subtitle'] }}</p>
                    @endif
                    @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn mb-3 sm:mb-0 sm:mr-4'])
                </div>
            </div>
        </div>
    </div>
