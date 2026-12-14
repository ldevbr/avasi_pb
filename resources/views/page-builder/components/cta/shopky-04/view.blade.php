<div class="overflow-x-clip">
    <div class="pb-container">
        <div class="flex flex-wrap -m-4">
            <div class="w-full md:w-1/2 p-4">
                <div class="group relative overflow-hidden rounded-2xl">
                    @if ($elements['background'] && ($backgroundUrl = $pb->image($data['background'])))
                    <img src="{{ $backgroundUrl }}" alt="" class="absolute w-full h-full transform group-hover:scale-105 rounded-2xl object-cover transition duration-200" aria-hidden="true">
                    <div class="absolute inset-0 bg-(--b-background)/70" aria-hidden="true"></div>
                    @endif
                </div>
            </div>
            <div class="w-full md:w-1/2 p-4">
                 <div class="pb-card p-8 flex flex-col justify-between h-full border border-(--b-text)/20">
                    <div class="w-full mb-16">
                        <h3 class="pb-title mb-4 text-(--b-heading)">{{ $data['title'] }}</h3>
                        @if ($elements['subtitle'] && filled($data['subtitle']))
                        <p class="pb-lead text-(--b-heading)">{{ $data['subtitle'] }}</p>
                        @endif
                    </div>
                    <div class="w-full">
                        @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn'])
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
