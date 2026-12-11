<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="max-w-6xl mx-auto">
      <div class="flex flex-wrap items-center justify-between -mx-4">
        <div class="hidden lg:block w-auto px-4">
        </div>
        <div class="w-full lg:w-2/3 px-4">
          <div class="max-w-3xl mx-auto">
            <div class="overflow-hidden">
                <div class="flex -m-3 overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
                    <div class="shrink-0 w-full p-3 snap-start">
                        <div class="flex flex-wrap items-center justify-between -mx-4">
                          <div class="w-full md:w-1/3 px-4 mb-8 md:mb-0">
                            <div class="max-w-md mx-auto lg:mx-0">
                              @if ($elements['image'])
                              @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'w-16 h-16 mb-6 rounded-full border-2 border-(--b-text)/20 shadow-sm img-fluid', 'placeholderClass' => 'w-16 h-16 mb-6 rounded-full border-2 border-(--b-text)/20 shadow-sm img-fluid'])
                              @endif
                              <h5 class="text-xl font-black mb-1 text-(--b-heading)">{{ $data['title'] }}</h5>
                              @if ($elements['subtitle'] && filled($data['subtitle']))
                              <span class="font-bold text-(--b-heading)">{{ $data['subtitle'] }}</span>
                              @endif
                            </div>
                          </div>
                          @if ($elements['extra_text'] && filled($data['extra_text']))
                          <div class="w-full md:w-2/3 xl:w-auto px-4">
                            <div class="max-w-md mx-auto lg:mx-0">
                              <p class="text-lg font-bold text-(--b-heading)">{{ $data['extra_text'] }}</p>
                            </div>
                          </div>
                          @endif
                        </div>
                    </div>
                    <div class="shrink-0 w-full p-3 snap-start">
                        <div class="flex flex-wrap items-center justify-between -mx-4">
                          <div class="w-full md:w-1/3 px-4 mb-8 md:mb-0">
                            <div class="max-w-md mx-auto lg:mx-0">
                              @if ($elements['image_2'])
                              @include('page-builder.partials.image', ['image' => $data['image_2'], 'class' => 'w-16 h-16 mb-6 rounded-full border-2 border-(--b-text)/20 shadow-sm img-fluid', 'placeholderClass' => 'w-16 h-16 mb-6 rounded-full border-2 border-(--b-text)/20 shadow-sm img-fluid'])
                              @endif
                              @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
                              <h5 class="text-xl font-black mb-1 text-(--b-heading)">{{ $data['extra_text_2'] }}</h5>
                              @endif
                              @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
                              <span class="font-bold text-(--b-heading)">{{ $data['extra_text_3'] }}</span>
                              @endif
                            </div>
                          </div>
                          @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
                          <div class="w-full md:w-2/3 xl:w-auto px-4">
                            <div class="max-w-md mx-auto lg:mx-0">
                              <p class="text-lg font-bold text-(--b-heading)">{{ $data['extra_text_4'] }}</p>
                            </div>
                          </div>
                          @endif
                        </div>
                    </div>
                    <div class="shrink-0 w-full p-3 snap-start">
                        <div class="flex flex-wrap items-center justify-between -mx-4">
                          <div class="w-full md:w-1/3 px-4 mb-8 md:mb-0">
                            <div class="max-w-md mx-auto lg:mx-0">
                              @if ($elements['image_3'])
                              @include('page-builder.partials.image', ['image' => $data['image_3'], 'class' => 'w-16 h-16 mb-6 rounded-full border-2 border-(--b-text)/20 shadow-sm img-fluid', 'placeholderClass' => 'w-16 h-16 mb-6 rounded-full border-2 border-(--b-text)/20 shadow-sm img-fluid'])
                              @endif
                              @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
                              <h5 class="text-xl font-black mb-1 text-(--b-heading)">{{ $data['extra_text_5'] }}</h5>
                              @endif
                              @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
                              <span class="font-bold text-(--b-heading)">{{ $data['extra_text_6'] }}</span>
                              @endif
                            </div>
                          </div>
                          @if ($elements['extra_text_7'] && filled($data['extra_text_7']))
                          <div class="w-full md:w-2/3 xl:w-auto px-4">
                            <div class="max-w-md mx-auto lg:mx-0">
                              <p class="text-lg font-bold text-(--b-heading)">{{ $data['extra_text_7'] }}</p>
                            </div>
                          </div>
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
