<div class="relative overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="max-w-5xl mx-auto">
        <div class="overflow-hidden">
            <div class="flex -m-10 overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
                <div class="shrink-0 w-full p-10 snap-start">
                    <div class="flex flex-wrap items-center -mx-4 mb-8">
                      @if ($elements['badge'] && filled($data['badge']))
                      <div class="w-full px-4 mb-20">
                        <span class="text-lg font-bold text-(--b-accent)">{{ $data['badge'] }}</span>
                      </div>
                      @endif
                      <div class="w-full lg:w-1/2 px-4 mb-12 lg:mb-0">
                        <div class="mb-10 pb-14 border-b border-(--b-text)/20">
                          <div class="flex flex-wrap">
                            @if ($elements['image'])
                            <div class="w-1/5">
                              @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'w-full', 'placeholderClass' => 'w-full aspect-[4/3]'])
                            </div>
                            @endif
                            <div class="w-4/5">
                              <h3 class="mb-14 text-4xl lg:text-5xl font-bold font-heading text-(--b-heading)">{{ $data['title'] }}</h3>
                              @foreach ($data['testimonials'] as $item)
                              <p class="mb-8 text-lg">{{ $item['quote'] }}</p>
                              @endforeach
                              </div>
                          </div>
                        </div>
                        <div class="w-4/5 ml-auto">
                          @if ($elements['images'] && filled($data['images']))
                          <div class="flex mb-4">
                            @foreach ($data['images'] as $item)
                            @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'mr-1 w-full', 'placeholderClass' => 'mr-1 w-full aspect-[4/3]'])
                            @endforeach
                            </div>
                          @endif
                          @if ($elements['subtitle'] && filled($data['subtitle']))
                          <h4 class="mb-1 text-3xl font-bold text-(--b-heading)">{{ $data['subtitle'] }}</h4>
                          @endif
                          @if ($elements['extra_text'] && filled($data['extra_text']))
                          <p>{{ $data['extra_text'] }}</p>
                          @endif
                        </div>
                      </div>
                      @if ($elements['image_2'])
                      <div class="w-full lg:w-1/2 px-4">
                        @include('page-builder.partials.image', ['image' => $data['image_2'], 'class' => 'h-64 md:h-96 lg:h-144 mb-10 lg:mb-0 mx-auto rounded-full object-cover object-top', 'placeholderClass' => 'h-64 md:h-96 lg:h-144 mb-10 lg:mb-0 mx-auto rounded-full object-cover object-top w-full'])
                      </div>
                      @endif
                    </div>
                </div>
                <div class="shrink-0 w-full p-10 snap-start">
                    <div class="flex flex-wrap items-center -mx-4 mb-8">
                      @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
                      <div class="w-full px-4 mb-20">
                        <span class="text-lg font-bold text-(--b-accent)">{{ $data['extra_text_2'] }}</span>
                      </div>
                      @endif
                      <div class="w-full lg:w-1/2 px-4 mb-12 lg:mb-0">
                        <div class="mb-10 pb-14 border-b border-(--b-text)/20">
                          <div class="flex flex-wrap">
                            @if ($elements['image_3'])
                            <div class="w-1/5">
                              @include('page-builder.partials.image', ['image' => $data['image_3'], 'class' => 'w-full', 'placeholderClass' => 'w-full aspect-[4/3]'])
                            </div>
                            @endif
                            <div class="w-4/5">
                              @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
                              <h3 class="mb-14 text-4xl lg:text-5xl font-bold font-heading text-(--b-heading)">{{ $data['extra_text_3'] }}</h3>
                              @endif
                              @if ($elements['items'] && filled($data['items']))
                              @foreach ($data['items'] as $item)
                              <p class="mb-8 text-lg">{{ $item['text'] }}</p>
                              @endforeach
                              @endif
                              </div>
                          </div>
                        </div>
                        <div class="w-4/5 ml-auto">
                          @if ($elements['images_2'] && filled($data['images_2']))
                          <div class="flex mb-4">
                            @foreach ($data['images_2'] as $item)
                            @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'mr-1 w-full', 'placeholderClass' => 'mr-1 w-full aspect-[4/3]'])
                            @endforeach
                            </div>
                          @endif
                          @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
                          <h4 class="mb-1 text-3xl font-bold text-(--b-heading)">{{ $data['extra_text_4'] }}</h4>
                          @endif
                          @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
                          <p>{{ $data['extra_text_5'] }}</p>
                          @endif
                        </div>
                      </div>
                      @if ($elements['image_4'])
                      <div class="w-full lg:w-1/2 px-4">
                        @include('page-builder.partials.image', ['image' => $data['image_4'], 'class' => 'h-64 md:h-96 lg:h-144 mb-10 lg:mb-0 mx-auto rounded-full object-cover object-top', 'placeholderClass' => 'h-64 md:h-96 lg:h-144 mb-10 lg:mb-0 mx-auto rounded-full object-cover object-top w-full'])
                      </div>
                      @endif
                    </div>
                </div>
                <div class="shrink-0 w-full p-10 snap-start">
                    <div class="flex flex-wrap items-center -mx-4 mb-8">
                      @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
                      <div class="w-full px-4 mb-20">
                        <span class="text-lg font-bold text-(--b-accent)">{{ $data['extra_text_6'] }}</span>
                      </div>
                      @endif
                      <div class="w-full lg:w-1/2 px-4 mb-12 lg:mb-0">
                        <div class="mb-10 pb-14 border-b border-(--b-text)/20">
                          <div class="flex flex-wrap">
                            @if ($elements['image_5'])
                            <div class="w-1/5">
                              @include('page-builder.partials.image', ['image' => $data['image_5'], 'class' => 'w-full', 'placeholderClass' => 'w-full aspect-[4/3]'])
                            </div>
                            @endif
                            <div class="w-4/5">
                              @if ($elements['extra_text_7'] && filled($data['extra_text_7']))
                              <h3 class="mb-14 text-4xl lg:text-5xl font-bold font-heading text-(--b-heading)">{{ $data['extra_text_7'] }}</h3>
                              @endif
                              @if ($elements['items_2'] && filled($data['items_2']))
                              @foreach ($data['items_2'] as $item)
                              <p class="mb-8 text-lg">{{ $item['text'] }}</p>
                              @endforeach
                              @endif
                              </div>
                          </div>
                        </div>
                        <div class="w-4/5 ml-auto">
                          @if ($elements['images_3'] && filled($data['images_3']))
                          <div class="flex mb-4">
                            @foreach ($data['images_3'] as $item)
                            @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'mr-1 w-full', 'placeholderClass' => 'mr-1 w-full aspect-[4/3]'])
                            @endforeach
                            </div>
                          @endif
                          @if ($elements['extra_text_8'] && filled($data['extra_text_8']))
                          <h4 class="mb-1 text-3xl font-bold text-(--b-heading)">{{ $data['extra_text_8'] }}</h4>
                          @endif
                          @if ($elements['extra_text_9'] && filled($data['extra_text_9']))
                          <p>{{ $data['extra_text_9'] }}</p>
                          @endif
                        </div>
                      </div>
                      @if ($elements['image_6'])
                      <div class="w-full lg:w-1/2 px-4">
                        @include('page-builder.partials.image', ['image' => $data['image_6'], 'class' => 'h-64 md:h-96 lg:h-144 mb-10 lg:mb-0 mx-auto rounded-full object-cover object-top', 'placeholderClass' => 'h-64 md:h-96 lg:h-144 mb-10 lg:mb-0 mx-auto rounded-full object-cover object-top w-full'])
                      </div>
                      @endif
                    </div>
                </div>
            </div>
        </div>
      <div class="text-center">
        <span class="inline-flex mr-2 items-center justify-center w-14 h-14 bg-(--b-accent) hover:bg-(--b-accent) rounded-full">
          <svg width="7" height="14" viewbox="0 0 7 14" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M6.84708 12.115C7.05097 12.3207 7.05097 12.6512 6.84708 12.8554C6.64319 13.0596 6.31377 13.0603 6.10987 12.8554L0.152917 6.87493C-0.0509739 6.67074 -0.0509738 6.34026 0.152917 6.13456L6.10988 0.154119C6.31377 -0.0500693 6.64319 -0.0500693 6.84708 0.154119C7.05097 0.359063 7.05097 0.690301 6.84708 0.894489L1.4143 6.50512L6.84708 12.115Z" fill="white"></path>
          </svg>
        </span>
        <span class="inline-flex items-center justify-center w-14 h-14 bg-(--b-accent) hover:bg-(--b-accent) rounded-full">
          <svg width="7" height="13" viewbox="0 0 7 13" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M0.15292 0.901511C-0.0509709 0.696057 -0.0509709 0.365972 0.15292 0.16203C0.356811 -0.0419136 0.686232 -0.0426689 0.890123 0.16203L6.84708 6.13528C7.05097 6.33923 7.05097 6.66931 6.84708 6.87476L0.890121 12.848C0.686231 13.052 0.35681 13.052 0.152919 12.848C-0.050972 12.6433 -0.0509719 12.3125 0.152919 12.1085L5.5857 6.50465L0.15292 0.901511Z" fill="white"></path>
          </svg>
        </span>
      </div>
    </div>
  </div>
</div>
