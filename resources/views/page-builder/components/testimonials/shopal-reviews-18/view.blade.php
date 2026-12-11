<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="max-w-6xl mx-auto">
      <div class="flex flex-wrap items-center justify-between -mx-4">
        <div class="hidden lg:block w-auto px-4">
        </div>
        <div class="w-full lg:w-2/3 px-4">
          <div class="max-w-3xl mx-auto text-center">
            @if ($elements['badge'] && filled($data['badge']))
            <span class="inline-block mb-5 text-sm font-black text-(--b-accent)">{{ $data['badge'] }}</span>
            @endif
            <div class="overflow-hidden">
                <div class="flex -m-3 overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
                    <div class="shrink-0 w-full p-3 snap-start">
                        <h2 class="text-2xl sm:text-3xl md:text-4xl font-black mb-8 text-(--b-heading)">{{ $data['title'] }}</h2>
                        @if ($elements['subtitle'] && filled($data['subtitle']))
                        <p class="max-w-lg mx-auto text-base sm:text-lg font-bold mb-9 text-(--b-heading)">{{ $data['subtitle'] }}</p>
                        @endif
                        <div>
                          @if ($elements['image'])
                          @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'w-16 h-16 mb-6 mx-auto rounded-full border-2 border-(--b-text)/20 shadow-sm img-fluid', 'placeholderClass' => 'w-16 h-16 mb-6 mx-auto rounded-full border-2 border-(--b-text)/20 shadow-sm img-fluid'])
                          @endif
                          @if ($elements['extra_text'] && filled($data['extra_text']))
                          <h5 class="text-xl font-black mb-1 text-(--b-heading)">{{ $data['extra_text'] }}</h5>
                          @endif
                          @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
                          <span class="font-bold text-(--b-heading)">{{ $data['extra_text_2'] }}</span>
                          @endif
                        </div>
                    </div>
                    <div class="shrink-0 w-full p-3 snap-start">
                        @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
                        <h2 class="text-2xl sm:text-3xl md:text-4xl font-black mb-8 text-(--b-heading)">{{ $data['extra_text_3'] }}</h2>
                        @endif
                        @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
                        <p class="max-w-lg mx-auto text-base sm:text-lg font-bold mb-9 text-(--b-heading)">{{ $data['extra_text_4'] }}</p>
                        @endif
                        <div>
                          @if ($elements['image_2'])
                          @include('page-builder.partials.image', ['image' => $data['image_2'], 'class' => 'w-16 h-16 mb-6 mx-auto rounded-full border-2 border-(--b-text)/20 shadow-sm img-fluid', 'placeholderClass' => 'w-16 h-16 mb-6 mx-auto rounded-full border-2 border-(--b-text)/20 shadow-sm img-fluid'])
                          @endif
                          @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
                          <h5 class="text-xl font-black mb-1 text-(--b-heading)">{{ $data['extra_text_5'] }}</h5>
                          @endif
                          @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
                          <span class="font-bold text-(--b-heading)">{{ $data['extra_text_6'] }}</span>
                          @endif
                        </div>
                    </div>
                    <div class="shrink-0 w-full p-3 snap-start">
                        @if ($elements['extra_text_7'] && filled($data['extra_text_7']))
                        <h2 class="text-2xl sm:text-3xl md:text-4xl font-black mb-8 text-(--b-heading)">{{ $data['extra_text_7'] }}</h2>
                        @endif
                        @if ($elements['extra_text_8'] && filled($data['extra_text_8']))
                        <p class="max-w-lg mx-auto text-base sm:text-lg font-bold mb-9 text-(--b-heading)">{{ $data['extra_text_8'] }}</p>
                        @endif
                        <div>
                          @if ($elements['image_3'])
                          @include('page-builder.partials.image', ['image' => $data['image_3'], 'class' => 'w-16 h-16 mb-6 mx-auto rounded-full border-2 border-(--b-text)/20 shadow-sm img-fluid', 'placeholderClass' => 'w-16 h-16 mb-6 mx-auto rounded-full border-2 border-(--b-text)/20 shadow-sm img-fluid'])
                          @endif
                          @if ($elements['extra_text_9'] && filled($data['extra_text_9']))
                          <h5 class="text-xl font-black mb-1 text-(--b-heading)">{{ $data['extra_text_9'] }}</h5>
                          @endif
                          @if ($elements['extra_text_10'] && filled($data['extra_text_10']))
                          <span class="font-bold text-(--b-heading)">{{ $data['extra_text_10'] }}</span>
                          @endif
                        </div>
                    </div>
                </div>
            </div>
          </div>
        </div>
        <div class="lg:hidden w-full px-4 mt-16">
          <div class="flex items-center justify-center">
          </div>
        </div>
        <div class="hidden lg:block w-auto px-4">
        </div>
      </div>
    </div>
  </div>
</div>
