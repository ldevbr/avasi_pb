<div class="overflow-hidden overflow-x-clip">
  <div class="flex flex-wrap">
    <div class="w-full md:w-1/2 relative">
      @if ($elements['background'] && ($backgroundUrl = $pb->image($data['background'])))
      <img src="{{ $backgroundUrl }}" alt="" class="absolute top-0 left-0 w-full h-full object-cover" aria-hidden="true">
      <div class="absolute inset-0 bg-(--b-background)/60" aria-hidden="true"></div>
      @endif
      <div class="absolute left-5 sm:left-10 right-5 sm:right-10 bottom-10">
        <h1 class="font-heading mb-8 text-6xl sm:text-9xl xl:text-9xl text-(--b-heading) font-semibold max-w-4xl">{{ $data['title'] }}</h1>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="text-xl font-medium text-(--b-heading) mb-10 tracking-tight">{{ $data['subtitle'] }}</p>
        @endif
        @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary inline-flex justify-center items-center text-center h-20 p-5 font-semibold tracking-tight text-2xl'])
      </div>
    </div>
    <div class="w-full md:w-1/2 relative">
      @if ($elements['background_2'] && ($background2Url = $pb->image($data['background_2'])))
      <img src="{{ $background2Url }}" alt="" class="absolute top-0 left-0 w-full h-full object-cover" aria-hidden="true">
      <div class="absolute inset-0 bg-(--b-background)/60" aria-hidden="true"></div>
      @endif
      <div class="absolute left-5 sm:left-10 right-5 sm:right-10 bottom-10">
        <div class="flex items-end justify-between flex-wrap gap-6">
          <div class="flex items-start flex-wrap gap-6">
            <div class="relative">
              <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewbox="0 0 48 48" fill="none"><circle cx="24" cy="24" r="24" fill="white"></circle></svg>
              <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewbox="0 0 20 20" fill="none">
                  <g clip-path="url(#clip0_231_4799)">
                    <path d="M17.9176 11.7658L15.0151 10L17.9176 8.23417C18.2196 8.05332 18.4825 7.81416 18.691 7.53063C18.8995 7.24711 19.0495 6.92489 19.1322 6.58279C19.2149 6.24069 19.2286 5.88554 19.1726 5.53808C19.1166 5.19061 18.9919 4.85778 18.8059 4.559C18.6199 4.26022 18.3762 4.00148 18.0891 3.79786C17.8021 3.59425 17.4773 3.44984 17.1338 3.37306C16.7904 3.29628 16.435 3.28866 16.0886 3.35066C15.7421 3.41266 15.4115 3.54303 15.116 3.73417L12.501 5.40833V2.5C12.501 1.83696 12.2376 1.20107 11.7687 0.732233C11.2999 0.263392 10.664 0 10.001 0C9.33793 0 8.70205 0.263392 8.23321 0.732233C7.76437 1.20107 7.50098 1.83696 7.50098 2.5V5.49L4.88597 3.73417C4.28962 3.37698 3.57683 3.26834 2.90114 3.43164C2.22546 3.59495 1.64096 4.01713 1.27356 4.60725C0.906154 5.19736 0.785255 5.90818 0.936903 6.58658C1.08855 7.26498 1.50061 7.85666 2.08431 8.23417L4.98681 10L2.08431 11.7658C1.50061 12.1433 1.08855 12.735 0.936903 13.4134C0.785255 14.0918 0.906154 14.8026 1.27356 15.3927C1.64096 15.9829 2.22546 16.4051 2.90114 16.5684C3.57683 16.7317 4.28962 16.623 4.88597 16.2658L7.50098 14.5675V17.5C7.50098 18.163 7.76437 18.7989 8.23321 19.2678C8.70205 19.7366 9.33793 20 10.001 20C10.664 20 11.2999 19.7366 11.7687 19.2678C12.2376 18.7989 12.501 18.163 12.501 17.5V14.5167L15.116 16.2667C15.7123 16.6239 16.4251 16.7325 17.1008 16.5692C17.7765 16.4059 18.361 15.9837 18.7284 15.3936C19.0958 14.8035 19.2167 14.0927 19.065 13.4143C18.9134 12.7359 18.5013 12.1433 17.9176 11.7658Z" fill="currentColor"></path>
                  </g>
                  <defs><clippath><rect width="20" height="20" fill="white"></rect></clippath></defs>
                </svg>
              </div>
            </div>
            @if ($elements['note'] && filled($data['note']))
            <h6 class="font-heading text-(--b-heading) text-2xl sm:text-4xl tracking-tight font-semibold w-56 sm:w-auto sm:max-w-xs">{{ $data['note'] }}</h6>
            @endif
          </div>
          <span class="flex items-center flex-wrap gap-3 group">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="27" viewbox="0 0 24 27" fill="none">
              <path d="M22.5 10.9019C24.5 12.0566 24.5 14.9434 22.5 16.0981L5.24999 26.0574C3.24999 27.2121 0.749999 25.7687 0.749999 23.4593L0.75 3.5407C0.75 1.2313 3.25 -0.212069 5.25 0.942631L22.5 10.9019Z" fill="currentColor"></path>
            </svg>
            @if ($elements['extra_text'] && filled($data['extra_text']))
            <h6 class="font-heading text-(--b-heading) text-xl font-semibold tracking-tight transition duration-200">{{ $data['extra_text'] }}</h6>
            @endif
          </span>
        </div>
      </div>
    </div>
  </div>
  <div class="pt-14 pb-24">
    <div class="container mx-auto px-4">
      <div class="flex flex-wrap max-w-7xl mx-auto -m-3">
        <div class="w-full md:w-1/2 p-3">
          <div class="bg-(--b-heading) rounded-4xl p-10 h-full lg:h-60 text-(--b-background)">
            <div class="flex flex-wrap -m-3">
              <div class="w-full lg:w-1/2 p-3">
                <div class="flex flex-col justify-between gap-6 xl:gap-12">
                  @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
                  <h6 class="font-heading text-4xl font-semibold max-w-xs tracking-tight text-(--b-heading)">{{ $data['extra_text_2'] }}</h6>
                  @endif
                  @if ($elements['secondary_button'])
                  <x-pb::button :pb="$pb" :button="$data['secondary_button']" class="inline-flex items-center gap-3 group mr-auto"><x-slot:after><div class="w-6 h-6 rounded-full border border-(--b-text)/20 group-hover:border-(--b-text)/20 transition duration-200 flex items-center justify-center"><svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewbox="0 0 12 12" fill="none"><path fill-rule="evenodd" clip-rule="evenodd" d="M6 1L5.2825 1.6965L9.086 5.5H1V6.5H9.086L5.293 10.293L6 11L11 6L6 1Z" fill="currentColor"></path></svg></div></x-slot:after></x-pb::button>
                  @endif
                </div>
              </div>
              <div class="w-full lg:w-1/2 p-3">
              </div>
            </div>
          </div>
        </div>
        <div class="w-full md:w-1/2 p-3">
          <div class="bg-(--b-heading) rounded-4xl p-10 h-full lg:h-60 text-(--b-background)">
            <div class="flex flex-wrap -m-3">
              <div class="w-full lg:w-1/2 p-3">
                <div class="flex flex-col justify-between gap-6 xl:gap-12">
                  @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
                  <h6 class="font-heading text-4xl font-semibold max-w-xs tracking-tight text-(--b-heading)">{{ $data['extra_text_3'] }}</h6>
                  @endif
                  @if ($elements['link'])
                  <x-pb::button :pb="$pb" :button="$data['link']" class="inline-flex items-center gap-3 group mr-auto"><x-slot:after><div class="w-6 h-6 rounded-full border border-(--b-text)/20 group-hover:border-(--b-text)/20 transition duration-200 flex items-center justify-center"><svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewbox="0 0 12 12" fill="none"><path fill-rule="evenodd" clip-rule="evenodd" d="M6 1L5.2825 1.6965L9.086 5.5H1V6.5H9.086L5.293 10.293L6 11L11 6L6 1Z" fill="currentColor"></path></svg></div></x-slot:after></x-pb::button>
                  @endif
                </div>
              </div>
              @if ($elements['image'])
              <div class="w-full lg:w-1/2 p-3">
                @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'mx-auto object-cover lg:mr-0 h-44', 'placeholderClass' => 'mx-auto object-cover lg:mr-0 h-44 w-full'])
              </div>
              @endif
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
