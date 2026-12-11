<div class="overflow-x-clip">
        <div class="p-4">
            <div class="max-w-xl lg:max-w-5xl mx-auto xl:max-w-none px-5 md:px-12 xl:px-24 rounded-2xl">
                <div class="container mx-auto px-4">
                    <div class="flex flex-wrap items-center -mx-4">
                        <div class="w-full lg:w-2/3 px-4 mb-8 lg:mb-0">
                            <div class="max-w-md xl:max-w-none">
                                <h1 class="font-heading text-4xl sm:text-5xl sm:text-6xl tracking-sm text-(--b-button-text) mb-6">{{ $data['title'] }}</h1>
                                @if ($elements['subtitle'] && filled($data['subtitle']))
                                <p class="text-lg text-(--b-button-text) opacity-80">{{ $data['subtitle'] }}</p>
                                @endif
                            </div>
                        </div>
                        <div class="w-full lg:w-1/3 px-4 lg:text-right">
                            @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-flex py-4 px-6 items-center justify-center text-lg font-medium border'])
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
