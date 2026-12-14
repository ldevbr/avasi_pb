<div class="relative overflow-hidden overflow-x-clip">
        <div class="pb-container relative">
            <div class="flex justify-end">
                <div class="max-w-md lg:max-w-xl xl:max-w-none mx-auto md:mx-0">
                    <h1 class="pb-title text-(--b-heading) mb-6">{{ $data['title'] }}</h1>
                    @if ($elements['subtitle'] && filled($data['subtitle']))
                    <p class="pb-lead text-(--b-heading) opacity-80 mb-10">{{ $data['subtitle'] }}</p>
                    @endif
                    @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn'])
                </div>
            </div>
        </div>
        <div class="md:hidden flex mt-20 items-center justify-center p-2 bg-(--b-heading)/10">
        </div>
    </div>
