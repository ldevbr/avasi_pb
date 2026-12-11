<div class="overflow-hidden relative overflow-x-clip">
    @if ($elements['background'] && ($backgroundUrl = $pb->image($data['background'])))
    <img src="{{ $backgroundUrl }}" alt="" class="absolute top-0 left-0 w-full h-full object-cover" aria-hidden="true">
    <div class="absolute inset-0 bg-(--b-background)/60" aria-hidden="true"></div>
    @endif
  <div class="container px-4 mx-auto relative">
    <div class="flex flex-wrap -mx-4 items-center">
      <div class="w-full md:w-1/2 lg:w-2/5 px-4 mb-20 lg:mb-0">
        <div class="max-w-md">
          @if ($elements['image'])
          @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'block mb-6 w-full', 'placeholderClass' => 'block mb-6 w-full aspect-[4/3]'])
          @endif
            <div class="overflow-hidden">
                <div class="flex -m-3 overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
                    <div class="shrink-0 w-full p-3 snap-start">
                        <h2 class="text-3xl md:text-4xl font-heading mb-12 text-(--b-heading)">{{ $data['title'] }}</h2>
                        @if ($elements['subtitle'] && filled($data['subtitle']))
                        <h5 class="text-xl font-heading mb-2 text-(--b-heading)">{{ $data['subtitle'] }}</h5>
                        @endif
                      @if ($elements['extra_text'] && filled($data['extra_text']))
                      <span class="text-(--b-text)">{{ $data['extra_text'] }}</span>
                      @endif
                    </div>
                    <div class="shrink-0 w-full p-3 snap-start">
                        @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
                        <h2 class="text-3xl md:text-4xl font-heading mb-12 text-(--b-heading)">{{ $data['extra_text_2'] }}</h2>
                        @endif
                        @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
                        <h5 class="text-xl font-heading mb-2 text-(--b-heading)">{{ $data['extra_text_3'] }}</h5>
                        @endif
                      @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
                      <span class="text-(--b-text)">{{ $data['extra_text_4'] }}</span>
                      @endif
                    </div>
                    <div class="shrink-0 w-full p-3 snap-start">
                        @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
                        <h2 class="text-3xl md:text-4xl font-heading mb-12 text-(--b-heading)">{{ $data['extra_text_5'] }}</h2>
                        @endif
                        @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
                        <h5 class="text-xl font-heading mb-2 text-(--b-heading)">{{ $data['extra_text_6'] }}</h5>
                        @endif
                      @if ($elements['extra_text_7'] && filled($data['extra_text_7']))
                      <span class="text-(--b-text)">{{ $data['extra_text_7'] }}</span>
                      @endif
                    </div>
                    <div class="shrink-0 w-full p-3 snap-start">
                        @if ($elements['extra_text_8'] && filled($data['extra_text_8']))
                        <h2 class="text-3xl md:text-4xl font-heading mb-12 text-(--b-heading)">{{ $data['extra_text_8'] }}</h2>
                        @endif
                        @if ($elements['extra_text_9'] && filled($data['extra_text_9']))
                        <h5 class="text-xl font-heading mb-2 text-(--b-heading)">{{ $data['extra_text_9'] }}</h5>
                        @endif
                      @if ($elements['extra_text_10'] && filled($data['extra_text_10']))
                      <span class="text-(--b-text)">{{ $data['extra_text_10'] }}</span>
                      @endif
                    </div>
                </div>
            </div>
        </div>
      </div>
      <div class="w-full md:w-1/2 lg:w-3/5 xl:w-7/12 px-4">
        <div class="relative pt-12 max-w-lg">
          @if ($elements['image_2'])
          @include('page-builder.partials.image', ['image' => $data['image_2'], 'class' => 'relative w-full', 'placeholderClass' => 'relative w-full aspect-[4/3]'])
          @endif
          <div class="relative flex justify-around xl:justify-start">
            <div class="xl:ml-4 mt-4">
              <ul class="flex">
                <li class="mr-2"><span class="block w-2 h-2 bg-(--b-accent)/10 transform rotate-45"></span></li>
                    <li class="mr-2"><span class="block w-2 h-2 bg-(--b-heading) transform rotate-45 text-(--b-background)"></span></li>
                    <li class="mr-2"><span class="block w-2 h-2 bg-(--b-heading) transform rotate-45 text-(--b-background)"></span></li>
                    <li><span class="block w-2 h-2 bg-(--b-heading) transform rotate-45 text-(--b-background)"></span></li>
              </ul>
            </div>
            <div class="xl:ml-44 inline-flex">
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
