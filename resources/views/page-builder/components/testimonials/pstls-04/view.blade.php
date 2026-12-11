<div class="overflow-x-clip relative">
  @if ($elements['background'] && ($backgroundUrl = $pb->image($data['background'])))
  <img src="{{ $backgroundUrl }}" alt="" class="absolute inset-0 size-full object-cover" aria-hidden="true">
  <div class="absolute inset-0 bg-(--b-background)/60" aria-hidden="true"></div>
  @endif
  <div class="container px-4 mx-auto relative">
    <div class="max-w-2xl lg:max-w-5xl mx-auto">
      <div class="flex flex-wrap -mx-4 mb-10 py-16 lg:py-20 px-6 lg:px-24 bg-(--b-background)">
        @if ($elements['image'])
        <div class="w-full md:w-1/6 px-4 mb-6 md:mb-0">@include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'w-full', 'placeholderClass' => 'w-full aspect-[4/3]'])</div>
        @endif
        <div class="w-full md:w-5/6 px-4">
            <div class="overflow-hidden">
                <div class="flex -m-3 overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
                    <div class="shrink-0 w-full p-3 snap-start">
                        <h2 class="text-2xl md:text-4xl font-heading text-(--b-heading) mb-10">{{ $data['title'] }}</h2>
                        @if ($elements['subtitle'] && filled($data['subtitle']))
                        <h5 class="text-xl font-heading text-(--b-heading)">{{ $data['subtitle'] }}</h5>
                        @endif
                      @if ($elements['extra_text'] && filled($data['extra_text']))
                      <span class="text-(--b-text)">{{ $data['extra_text'] }}</span>
                      @endif
                    </div>
                    <div class="shrink-0 w-full p-3 snap-start">
                        @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
                        <h2 class="text-2xl md:text-4xl font-heading text-(--b-heading) mb-10">{{ $data['extra_text_2'] }}</h2>
                        @endif
                        @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
                        <h5 class="text-xl font-heading text-(--b-heading)">{{ $data['extra_text_3'] }}</h5>
                        @endif
                      @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
                      <span class="text-(--b-text)">{{ $data['extra_text_4'] }}</span>
                      @endif
                    </div>
                    <div class="shrink-0 w-full p-3 snap-start">
                        @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
                        <h2 class="text-2xl md:text-4xl font-heading text-(--b-heading) mb-10">{{ $data['extra_text_5'] }}</h2>
                        @endif
                        @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
                        <h5 class="text-xl font-heading text-(--b-heading)">{{ $data['extra_text_6'] }}</h5>
                        @endif
                      @if ($elements['extra_text_7'] && filled($data['extra_text_7']))
                      <span class="text-(--b-text)">{{ $data['extra_text_7'] }}</span>
                      @endif
                    </div>
                </div>
            </div>
          <div class="flex items-center mt-6">
            <span class="inline-block p-2 border-2 border-(--b-accent) mr-6 rounded-full">
            </span>
            <span class="inline-block p-2 border-2 transparent mr-6 rounded-full">
            </span>
            <span class="inline-block p-2 border-2 transparent rounded-full">
            </span>
          </div>
        </div>
      </div>
      <div>
        <ul class="flex justify-center">
          <li><span class="inline-block w-2 h-2 mr-2 transform rotate-45"></span></li>
          <li><span class="inline-block w-2 h-2 mr-2 transform rotate-45"></span></li>
          <li><span class="inline-block w-2 h-2 mr-2 transform rotate-45"></span></li>
        </ul>
      </div>
    </div>
  </div>
</div>
