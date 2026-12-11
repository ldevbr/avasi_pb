<div class="relative overflow-hidden overflow-x-clip">
  @if ($elements['images'] && filled($data['images']))
  @foreach ($data['images'] as $item)
  <div class="hidden lg:block absolute bottom-0 left-0 max-w-2xs lg:max-w-sm">
    @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'absolute top-0 left-0 w-64 2xl:w-80 -mt-16 ml-6 img-fluid', 'placeholderClass' => 'absolute top-0 left-0 w-64 2xl:w-80 -mt-16 ml-6 img-fluid aspect-[4/3]'])
  </div>
  @endforeach
  @endif
  <div class="container px-4 pt-20 lg:pt-40 mx-auto relative">
    <div class="max-w-md xl:max-w-lg 2xl:max-w-xl mx-auto text-center">
        <div class="overflow-hidden">
            <div class="flex overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
                <div class="shrink-0 w-full p-3 snap-start">
                    <h1 class="font-heading text-3xl sm:text-4xl 2xl:text-5xl font-black mb-6 text-(--b-heading)">{{ $data['title'] }}</h1>
                    @if ($elements['subtitle'] && filled($data['subtitle']))
                    <p class="max-w-md mx-auto text-lg font-bold mb-12">{{ $data['subtitle'] }}</p>
                    @endif
                </div>
                <div class="shrink-0 w-full p-3 snap-start">
                    @if ($elements['extra_text'] && filled($data['extra_text']))
                    <h1 class="font-heading text-3xl sm:text-4xl 2xl:text-5xl font-black mb-6 text-(--b-heading)">{{ $data['extra_text'] }}</h1>
                    @endif
                    @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
                    <p class="max-w-md mx-auto text-lg font-bold mb-12">{{ $data['extra_text_2'] }}</p>
                    @endif
                </div>
                <div class="shrink-0 w-full p-3 snap-start">
                    @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
                    <h1 class="font-heading text-3xl sm:text-4xl 2xl:text-5xl font-black mb-6 text-(--b-heading)">{{ $data['extra_text_3'] }}</h1>
                    @endif
                    @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
                    <p class="max-w-md mx-auto text-lg font-bold mb-12">{{ $data['extra_text_4'] }}</p>
                    @endif
                </div>
                <div class="shrink-0 w-full p-3 snap-start">
                    @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
                    <h1 class="font-heading text-3xl sm:text-4xl 2xl:text-5xl font-black mb-6 text-(--b-heading)">{{ $data['extra_text_5'] }}</h1>
                    @endif
                    @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
                    <p class="max-w-md mx-auto text-lg font-bold mb-12">{{ $data['extra_text_6'] }}</p>
                    @endif
                </div>
                <div class="shrink-0 w-full p-3 snap-start">
                    @if ($elements['extra_text_7'] && filled($data['extra_text_7']))
                    <h1 class="font-heading text-3xl sm:text-4xl 2xl:text-5xl font-black mb-6 text-(--b-heading)">{{ $data['extra_text_7'] }}</h1>
                    @endif
                    @if ($elements['extra_text_8'] && filled($data['extra_text_8']))
                    <p class="max-w-md mx-auto text-lg font-bold mb-12">{{ $data['extra_text_8'] }}</p>
                    @endif
                </div>
                <div class="shrink-0 w-full p-3 snap-start">
                    @if ($elements['extra_text_9'] && filled($data['extra_text_9']))
                    <h1 class="font-heading text-3xl sm:text-4xl 2xl:text-5xl font-black mb-6 text-(--b-heading)">{{ $data['extra_text_9'] }}</h1>
                    @endif
                    @if ($elements['extra_text_10'] && filled($data['extra_text_10']))
                    <p class="max-w-md mx-auto text-lg font-bold mb-12">{{ $data['extra_text_10'] }}</p>
                    @endif
                </div>
            </div>
        </div>
      <div class="sm:flex mb-24 items-center justify-center">
        @if ($elements['extra_text_11'] && filled($data['extra_text_11']))
        <span class="group relative inline-block h-12 w-full sm:w-48 mb-2 sm:mb-0 sm:mr-6 bg-(--b-heading) rounded-md text-(--b-background)">
          <div class="absolute top-0 left-0 transform -translate-y-1 -translate-x-1 w-full h-full group-hover:translate-y-0 group-hover:translate-x-0 transition duration-300">
            <div class="flex h-full w-full items-center justify-center bg-(--b-accent) border-2 border-(--b-button-text)/20 rounded-md">
              <span class="text-base font-black text-(--b-button-text)">{{ $data['extra_text_11'] }}</span>
            </div>
          </div>
        </span>
        @endif
        @if ($elements['extra_text_12'] && filled($data['extra_text_12']))
        <span class="group relative inline-block h-12 w-full sm:w-36 bg-(--b-heading) rounded-md text-(--b-background)">
          <div class="absolute top-0 left-0 transform -translate-y-1 -translate-x-1 w-full h-full group-hover:translate-y-0 group-hover:translate-x-0 transition duration-300">
            <div class="flex h-full w-full items-center justify-center bg-(--b-accent) border-2 border-(--b-button-text)/20 rounded-md">
              <span class="text-base font-black text-(--b-button-text)">{{ $data['extra_text_12'] }}</span>
            </div>
          </div>
        </span>
        @endif
      </div>
      <div class="flex items-center justify-center">
      </div>
    </div>
  </div>
  <div class="lg:hidden flex flex-wrap justify-between mt-32">
    <div class="w-full md:w-1/2 lg:w-1/3 mb-8 sm:mb-0">
      <div class="relative max-w-xs">
      </div>
    </div>
    <div class="w-full md:w-1/2 lg:w-1/3">
      <div class="relative max-w-xs ml-auto">
      </div>
    </div>
  </div>
</div>
