<div class="relative overflow-x-clip">
    <div class="flex flex-wrap">
        <div class="w-full md:w-3/5 xl:w-2/3">
            <div class="pt-36 pb-20 px-12 xl:pt-48 md:pb-40 md:pr-0">
                <div class="max-w-2xl">
                    <h1 class="mb-12 font-heading text-4xl md:text-5xl xl:text-6xl font-bold text-(--b-heading)">{{ $data['title'] }}</h1>
                    @if ($elements['subtitle'] && filled($data['subtitle']))
                    <p class="mb-16 text-3xl text-(--b-heading) font-light leading-tight">{{ $data['subtitle'] }}</p>
                    @endif
                    @if ($elements['images'] && filled($data['images']))
                    <div class="flex flex-wrap -m-2">
                        @foreach ($data['images'] as $item)
                        <div class="w-auto p-2">
                            <span>
                                @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'h-14', 'placeholderClass' => 'h-14 w-full'])
                            </span>
                        </div>
                        @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
        <div class="relative w-full md:w-2/5 xl:w-1/3">
            <div class="flex flex-col justify-center h-96 md:h-full text-center bg-(--b-heading) overflow-hidden relative text-(--b-background)">
                @if ($elements['background'] && ($backgroundUrl = $pb->image($data['background'])))
                <img src="{{ $backgroundUrl }}" alt="" class="absolute top-0 left-0 w-full h-full object-cover select-none" aria-hidden="true">
                <div class="absolute inset-0 bg-(--b-background)/70" aria-hidden="true"></div>
                @endif
                @if ($elements['image'])
                <div class="absolute top-24 xl:-left-1/2 w-full">
                    @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'object-cover mx-auto transform hover:scale-105 transition duration-500 w-full', 'placeholderClass' => 'object-cover mx-auto transform hover:scale-105 transition duration-500 w-full aspect-[4/3]'])
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
