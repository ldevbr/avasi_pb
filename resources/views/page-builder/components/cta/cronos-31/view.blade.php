<div class="overflow-x-clip">
    <div class="container mx-auto px-4">
        <div class="flex flex-wrap items-center justify-center">
            <div class="hidden lg:block">
            </div>
            <div class="mb-10 flex lg:hidden justify-center w-full">
            </div>
            <div class="flex-1 w-full">
                @if ($elements['badge'] && filled($data['badge']))
                <div class="flex justify-center mb-6">
                    <div class="bg-(--b-accent) py-1 px-2 text-xs text-(--b-button-text) font-bold inline-block">{{ $data['badge'] }}</div>
                </div>
                @endif
                <div class="overflow-hidden">
                    <div class="flex -mx-4 overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
                        <div class="shrink-0 px-4 w-full snap-start">
                            <h1 class="font-heading text-(--b-heading) text-center text-4xl lg:text-5xl font-bold max-w-2xl lg:max-w-5xl mx-auto mb-4">{{ $data['title'] }}</h1>
                            @if ($elements['subtitle'] && filled($data['subtitle']))
                            <p class="text-(--b-accent) text-center max-w-xl mx-auto mb-6">{{ $data['subtitle'] }}</p>
                            @endif
                        </div>
                        <div class="shrink-0 px-4 w-full snap-start">
                            @if ($elements['extra_text'] && filled($data['extra_text']))
                            <h1 class="font-heading text-(--b-heading) text-center text-4xl lg:text-5xl font-bold max-w-2xl lg:max-w-5xl mx-auto mb-4">{{ $data['extra_text'] }}</h1>
                            @endif
                            @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
                            <p class="text-(--b-accent) text-center max-w-xl mx-auto mb-6">{{ $data['extra_text_2'] }}</p>
                            @endif
                        </div>
                        <div class="shrink-0 px-4 w-full snap-start">
                            @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
                            <h1 class="font-heading text-(--b-heading) text-center text-4xl lg:text-5xl font-bold max-w-2xl lg:max-w-5xl mx-auto mb-4">{{ $data['extra_text_3'] }}</h1>
                            @endif
                            @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
                            <p class="text-(--b-accent) text-center max-w-xl mx-auto mb-6">{{ $data['extra_text_4'] }}</p>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="flex justify-center">
                    @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn px-6 py-3 block text-center w-full sm:w-auto text-sm font-bold'])
                </div>
            </div>
            <div class="hidden lg:block">
            </div>
        </div>
    </div>
</div>
