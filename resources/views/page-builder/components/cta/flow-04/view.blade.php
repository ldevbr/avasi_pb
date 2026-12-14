<div class="overflow-x-clip">
        <div class="p-4">
            <div class="pb-container max-w-xl xl:max-w-none rounded-2xl">
                <div class="pb-container">
                    <div class="flex flex-wrap items-center -mx-4">
                        <div class="w-full lg:w-2/3 px-4 mb-8 lg:mb-0">
                            <div class="max-w-md xl:max-w-none">
                                <h1 class="pb-title text-(--b-heading) mb-6">{{ $data['title'] }}</h1>
                                @if ($elements['subtitle'] && filled($data['subtitle']))
                                <p class="pb-lead text-(--b-heading) opacity-80">{{ $data['subtitle'] }}</p>
                                @endif
                            </div>
                        </div>
                        <div class="w-full lg:w-1/3 px-4 lg:text-right">
                            @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn'])
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
