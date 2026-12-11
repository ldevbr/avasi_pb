<div class="overflow-x-clip">
  <div class="relative">
    <div class="container mx-auto px-4">
      <div class="pb-16 2xl:pb-80">
        <div class="flex flex-wrap -m-8">
          <div class="w-full md:w-1/2 p-8">
            @if ($elements['badge'] && filled($data['badge']))
            <span class="inline-block 2xl:pt-20 mb-5 text-2xl text-(--b-heading) font-semibold tracking-tight">{{ $data['badge'] }}</span>
            @endif
            <h1 class="font-heading relative z-10 mb-11 tracking-tight text-7xl sm:text-8xl md:text-9xl xl:text-9xl 2xl:text-9xl text-(--b-heading) font-semibold">{{ $data['title'] }}</h1>
            @if ($elements['subtitle'] && filled($data['subtitle']))
            <p class="relative z-10 mb-16 text-2xl text-(--b-text) font-semibold tracking-tight">{{ $data['subtitle'] }}</p>
            @endif
            <div class="relative z-10 flex flex-wrap gap-10">
              @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-flex items-center tracking-tight justify-center w-full sm:w-auto py-5 px-8 text-center h-20 text-2xl font-semibold'])
              @if ($elements['secondary_button'])
              <x-pb::button :pb="$pb" :button="$data['secondary_button']" class="w-full sm:w-auto flex items-center justify-center gap-3 group"><x-slot:after><div class="w-6 h-6 rounded-full border border-(--b-text)/20 flex items-center justify-center"><svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewbox="0 0 12 12" fill="none"><path fill-rule="evenodd" clip-rule="evenodd" d="M6 1L5.2825 1.6965L9.086 5.5H1V6.5H9.086L5.293 10.293L6 11L11 6L6 1Z" fill="white"></path></svg></div></x-slot:after></x-pb::button>
              @endif
            </div>
          </div>
          <div class="relative w-full md:w-1/2 p-8 2xl:absolute 2xl:right-0 2xl:max-w-7xl 2xl:w-full">
            <div class="flex flex-wrap justify-end 3xl:justify-center -mx-4">
              <div class="w-full lg:w-2/3 2xl:max-w-md p-4">
                <div class="h-full bg-(--b-background) border border-(--b-text)/20 rounded-3xl pt-10 pb-8 px-12">
                  <div class="flex flex-wrap -m-4 mb-5">
                    @if ($elements['note'] && filled($data['note']))
                    <div class="w-full lg:w-full xl:w-1/2 p-4">
                      <h6 class="font-heading text-4xl text-(--b-heading) font-semibold tracking-tight">{{ $data['note'] }}</h6>
                    </div>
                    @endif
                    <div class="w-full lg:w-full xl:w-1/2 p-4">
                    </div>
                  </div>
                  @if ($elements['link'])
                  <x-pb::button :pb="$pb" :button="$data['link']" class="inline-flex items-center gap-3 group mr-auto"><x-slot:after><div><div class="w-6 h-6 rounded-full border border-(--b-text)/20 flex items-center justify-center"><svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewbox="0 0 12 12" fill="none"><path fill-rule="evenodd" clip-rule="evenodd" d="M6 1L5.2825 1.6965L9.086 5.5H1V6.5H9.086L5.293 10.293L6 11L11 6L6 1Z" fill="white"></path></svg></div></div></x-slot:after></x-pb::button>
                  @endif
                </div>
              </div>
            </div>
            <div class="flex flex-wrap justify-end -mx-4">
              <div class="w-full sm:w-1/2 md:w-full 3xl:w-96 lg:hidden 3xl:block p-4">
              </div>
              <div class="w-full sm:w-1/2 md:w-full lg:w-full xl:w-1/2 2xl:w-80 p-4">
                <div class="relative h-48 sm:h-full md:h-48 xl:h-full">
                  @if ($elements['background'] && ($backgroundUrl = $pb->image($data['background'])))
                  <img src="{{ $backgroundUrl }}" alt="" class="absolute inset-0 w-full h-full object-cover rounded-3xl" aria-hidden="true">
                  <div class="absolute inset-0 bg-(--b-background)/60" aria-hidden="true"></div>
                  @endif
                  <div class="absolute left-3 right-3 bottom-5">
                    <div class="flex items-center justify-between flex-wrap gap-4">
                      @if ($elements['extra_text'] && filled($data['extra_text']))
                      <h6 class="font-heading text-(--b-heading) font-semibold w-40 tracking-tight">{{ $data['extra_text'] }}</h6>
                      @endif
                      @if ($elements['image'])
                      @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'object-cover w-20 h-20 rounded-full', 'placeholderClass' => 'object-cover w-20 h-20 rounded-full'])
                      @endif
                    </div>
                  </div>
                </div>
              </div>
              <div class="w-full lg:flex-1 xl:w-1/2 2xl:max-w-md p-4">
                <div class="h-full flex flex-col justify-between bg-(--b-background) border border-(--b-text)/20 rounded-3xl pt-10 pb-8 px-12">
                  <div class="flex flex-wrap -m-4 mb-5">
                    @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
                    <div class="w-full sm:w-1/2 lg:w-full xl:w-1/2 p-4">
                      <h6 class="font-heading text-4xl text-(--b-heading) font-semibold tracking-tight">{{ $data['extra_text_2'] }}</h6>
                    </div>
                    @endif
                    @if ($elements['image_2'])
                    <div class="w-full sm:w-1/2 lg:w-full xl:w-1/2 p-4">
                      @include('page-builder.partials.image', ['image' => $data['image_2'], 'class' => 'mx-auto w-36 h-28 object-cover sm:mr-0 lg:mx-auto xl:mr-0', 'placeholderClass' => 'mx-auto w-36 h-28 object-cover sm:mr-0 lg:mx-auto xl:mr-0'])
                    </div>
                    @endif
                  </div>
                  @if ($elements['link_2'])
                  <x-pb::button :pb="$pb" :button="$data['link_2']" class="inline-flex items-center gap-3 group mr-auto"><x-slot:after><div><div class="w-6 h-6 rounded-full border border-(--b-text)/20 flex items-center justify-center"><svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewbox="0 0 12 12" fill="none"><path fill-rule="evenodd" clip-rule="evenodd" d="M6 1L5.2825 1.6965L9.086 5.5H1V6.5H9.086L5.293 10.293L6 11L11 6L6 1Z" fill="white"></path></svg></div></div></x-slot:after></x-pb::button>
                  @endif
                </div>
              </div>
            </div>
            <div class="flex flex-wrap 2xl:justify-end 3xl:justify-start -mx-4">
              <div class="w-full sm:w-1/2 md:w-full xl:w-1/2 2xl:max-w-md p-4">
                <div class="bg-(--b-background) border border-(--b-text)/20 rounded-3xl py-8 px-12 flex flex-col items-center h-full">
                  @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
                  <h2 class="font-heding text-center text-(--b-heading) text-xl font-semibold mb-4 tracking-tight">{{ $data['extra_text_3'] }}</h2>
                  @endif
                  <div class="flex lg:items-center justify-between flex-wrap -m-3.5">
                    <div class="w-full md:w-1/2 xl:w-full 2xl:w-1/2 p-3.5">
                      <div class="pt-6 pb-5 px-4 bg-(--b-surface) rounded-3xl">
                        @if ($elements['image_3'])
                        @include('page-builder.partials.image', ['image' => $data['image_3'], 'class' => 'mb-3 w-14 h-14 object-cover rounded-full', 'placeholderClass' => 'mb-3 w-14 h-14 object-cover rounded-full'])
                        @endif
                        @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
                        <h2 class="text-(--b-heading) font-semibold mb-2 tracking-tight">{{ $data['extra_text_4'] }}</h2>
                        @endif
                        <span>
                          <div class="w-6 h-6 rounded-full bg-(--b-heading) border border-(--b-background)/20 group-hover:border-(--b-background)/20 transition duration-200 inline-flex items-center justify-center text-(--b-background)">
                            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewbox="0 0 12 12" fill="none">
                              <path fill-rule="evenodd" clip-rule="evenodd" d="M6 1L5.2825 1.6965L9.086 5.5H1V6.5H9.086L5.293 10.293L6 11L11 6L6 1Z" fill="currentColor"></path>
                            </svg>
                          </div>
                        </span>
                      </div>
                    </div>
                    @if ($elements['images'] && filled($data['images']))
                    <div class="w-full md:w-1/2 xl:w-full 2xl:w-1/2 p-3.5">
                      <div class="flex flex-wrap -m-2">
                        @foreach ($data['images'] as $item)
                        <div class="w-auto p-2">
                          @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'w-16 h-16 object-cover rounded-2xl', 'placeholderClass' => 'w-16 h-16 object-cover rounded-2xl'])
                        </div>
                        @endforeach
                        </div>
                    </div>
                    @endif
                  </div>
                </div>
              </div>
              <div class="w-full sm:w-1/2 md:w-full xl:w-1/2 2xl:w-80 p-4">
                <div class="rounded-3xl relative flex flex-col justify-center overflow-hidden h-full py-14 px-10">
                  @if ($elements['background_2'] && ($background2Url = $pb->image($data['background_2'])))
                  <img src="{{ $background2Url }}" alt="" class="absolute top-0 left-0 object-cover w-full h-full" aria-hidden="true">
                  <div class="absolute inset-0 bg-(--b-background)/60" aria-hidden="true"></div>
                  @endif
                  <div class="relative z-10">
                    @if ($elements['image_4'])
                    <div class="flex justify-center mb-2">
                      @include('page-builder.partials.image', ['image' => $data['image_4'], 'class' => 'w-14 h-14 object-cover rounded-full', 'placeholderClass' => 'w-14 h-14 object-cover rounded-full'])
                    </div>
                    @endif
                    @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
                    <h5 class="font-heading text-center text-5xl sm:text-7xl font-semibold mb-2 tracking-tight text-(--b-heading)">{{ $data['extra_text_5'] }}</h5>
                    @endif
                    @if ($elements['link_3'])
                    <div class="flex justify-center">@include('page-builder.partials.button', ['button' => $data['link_3'], 'class' => 'inline-flex text-(--b-background) hover:text-(--b-text) transition duration-200 font-semibold tracking-tight'])</div>
                    @endif
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
