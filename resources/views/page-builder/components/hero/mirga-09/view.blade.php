<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="relative mt-32 mb-20 lg:mt-64 lg:mb-40">
      <h1 class="pb-display text-(--b-heading) text-center">{{ $data['title'] }}</h1>
      @if ($elements['items'] && filled($data['items']))
      @foreach ($data['items'] as $item)
      <div class="hidden sm:block absolute -top-6 lg:-top-8 xl:-top-12 -left-2 sm:left-12 md:left-16 lg:left-32 xl:left-40 2xl:left-16">
        <h6 class="w-40 md:w-48 lg:w-56 text-(--b-heading)">{{ $item['text'] }}</h6>
      </div>
      @endforeach
      @endif
      </div>
    <div class="flex flex-wrap justify-center lg:items-end -mx-4">
      <div class="w-full sm:w-1/2 lg:w-1/3 xl:flex-1 p-4">
        <div class="pb-card h-full bg-(--b-background) border border-(--b-text)/20 pt-10 pb-8 px-12">
          <div class="flex flex-wrap -m-4 mb-5">
            @if ($elements['subtitle'] && filled($data['subtitle']))
            <div class="w-full lg:w-full xl:w-1/2 p-4">
              <h6 class="pb-lead text-(--b-heading)">{{ $data['subtitle'] }}</h6>
            </div>
            @endif
            <div class="w-full lg:w-full xl:w-1/2 p-4">
            </div>
          </div>
          <x-pb::button :pb="$pb" :button="$data['button']" class="pb-link inline-flex items-center gap-3 group mr-auto"><x-slot:after><div><div class="w-6 h-6 rounded-full border border-(--b-text)/20 flex items-center justify-center"><svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewbox="0 0 12 12" fill="none"><path fill-rule="evenodd" clip-rule="evenodd" d="M6 1L5.2825 1.6965L9.086 5.5H1V6.5H9.086L5.293 10.293L6 11L11 6L6 1Z" fill="white"></path></svg></div></div></x-slot:after></x-pb::button>
        </div>
      </div>
      <div class="w-full sm:w-1/2 lg:w-1/3 xl:max-w-sm p-4">
        <div class="pb-card h-full lg:h-auto flex flex-col justify-center bg-(--b-background) border border-(--b-text)/20 py-12 px-9">
          @if ($elements['image'])
          @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'mx-auto w-16 h-16 mb-5 pb-media'])
          @endif
          @if ($elements['note'] && filled($data['note']))
          <h6 class="text-center text-(--b-heading)">{{ $data['note'] }}</h6>
          @endif
        </div>
      </div>
      <div class="w-full lg:w-1/3 xl:flex-1 p-4">
        <div class="pb-card h-full bg-(--b-background) border border-(--b-text)/20 pt-10 pb-8 px-12">
          <div class="flex flex-wrap -m-4 mb-5">
            @if ($elements['extra_text'] && filled($data['extra_text']))
            <div class="w-full sm:w-1/2 lg:w-full xl:w-1/2 p-4">
              <h6 class="text-(--b-heading)">{{ $data['extra_text'] }}</h6>
            </div>
            @endif
            @if ($elements['image_2'])
            <div class="w-full sm:w-1/2 lg:w-full xl:w-1/2 p-4">
              @include('page-builder.partials.image', ['image' => $data['image_2'], 'role' => 'photo', 'frame' => 'mx-auto w-36 h-28 sm:mr-0 lg:mx-auto xl:mr-0'])
            </div>
            @endif
          </div>
          @if ($elements['secondary_button'])
          <x-pb::button :pb="$pb" :button="$data['secondary_button']" class="pb-link inline-flex items-center gap-3 group mr-auto"><x-slot:after><div><div class="w-6 h-6 rounded-full border border-(--b-text)/20 flex items-center justify-center"><svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewbox="0 0 12 12" fill="none"><path fill-rule="evenodd" clip-rule="evenodd" d="M6 1L5.2825 1.6965L9.086 5.5H1V6.5H9.086L5.293 10.293L6 11L11 6L6 1Z" fill="white"></path></svg></div></div></x-slot:after></x-pb::button>
          @endif
        </div>
      </div>
    </div>
    <div class="flex flex-wrap justify-center -mx-4">
      <div class="w-full sm:w-1/2 lg:w-3/12 p-4">
        <div class="relative h-48 sm:h-full">
          @if ($elements['background'] && ($backgroundUrl = $pb->image($data['background'])))
          <img src="{{ $backgroundUrl }}" alt="" class="absolute inset-0 w-full h-full object-cover rounded-3xl" aria-hidden="true">
          <div class="absolute inset-0 bg-(--b-background)/60" aria-hidden="true"></div>
          @endif
          <div class="absolute left-3 right-3 bottom-5">
            <div class="flex items-center justify-between flex-wrap gap-4">
              @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
              <h6 class="text-(--b-heading) w-40">{{ $data['extra_text_2'] }}</h6>
              @endif
              @if ($elements['image_3'])
              @include('page-builder.partials.image', ['image' => $data['image_3'], 'role' => 'photo', 'frame' => 'w-20 h-20 rounded-full'])
              @endif
            </div>
          </div>
        </div>
      </div>
      <div class="w-full sm:w-1/2 lg:w-1/2 xl:w-5/12 2xl:w-4/12 p-4">
        <div class="pb-card bg-(--b-background) border border-(--b-text)/20 py-8 px-12 max-w-md lg:max-w-none mx-auto flex flex-col items-center h-full">
          @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
          <h2 class="text-center text-(--b-heading) mb-7">{{ $data['extra_text_3'] }}</h2>
          @endif
          <div class="flex lg:items-center justify-between flex-wrap -m-2">
            <div class="w-full sm:w-1/2 p-2">
              <div class="pb-card pt-6 pb-5 px-4 bg-(--b-surface)">
                @if ($elements['image_4'])
                @include('page-builder.partials.image', ['image' => $data['image_4'], 'role' => 'photo', 'frame' => 'mb-3 w-14 h-14 rounded-full'])
                @endif
                @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
                <h2 class="text-(--b-heading) mb-2">{{ $data['extra_text_4'] }}</h2>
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
            <div class="w-full sm:w-1/2 p-2">
              <div class="flex flex-wrap sm:justify-end -m-2">
                @foreach ($data['images'] as $item)
                <div class="w-auto p-2">
                  @include('page-builder.partials.image', ['image' => $item['image'], 'role' => 'photo', 'frame' => 'w-16 h-16 pb-media'])
                </div>
                @endforeach
                </div>
            </div>
            @endif
          </div>
        </div>
      </div>
      <div class="w-full lg:w-3/12 p-4">
        <div class="rounded-3xl relative overflow-hidden h-full py-14 px-10">
          @if ($elements['background_2'] && ($background2Url = $pb->image($data['background_2'])))
          <img src="{{ $background2Url }}" alt="" class="absolute top-0 left-0 object-cover w-full h-full" aria-hidden="true">
          <div class="absolute inset-0 bg-(--b-background)/60" aria-hidden="true"></div>
          @endif
          <div class="relative z-10">
            @if ($elements['image_5'])
            <div class="flex justify-center mb-2">
              @include('page-builder.partials.image', ['image' => $data['image_5'], 'role' => 'photo', 'frame' => 'w-14 h-14 rounded-full'])
            </div>
            @endif
            @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
            <h5 class="text-center mb-2 text-(--b-heading)">{{ $data['extra_text_5'] }}</h5>
            @endif
            @if ($elements['link'])
            <div class="flex justify-center">@include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'pb-link inline-flex transition duration-200'])</div>
            @endif
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
