<div class="overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="relative mt-32 mb-20 lg:mt-64 lg:mb-40">
      <h1 class="font-heading tracking-tight text-7xl sm:text-8xl md:text-9xl xl:text-9xl 2xl:text-9xl text-(--b-heading) text-center font-semibold">{{ $data['title'] }}</h1>
      @if ($elements['items'] && filled($data['items']))
      @foreach ($data['items'] as $item)
      <div class="hidden sm:block absolute -top-6 lg:-top-8 xl:-top-12 -left-2 sm:left-12 md:left-16 lg:left-32 xl:left-40 2xl:left-16 3xl:left-40">
        <h6 class="font-heading md:text-xl lg:text-2xl font-semibold w-40 md:w-48 lg:w-56 text-(--b-heading) tracking-tight">{{ $item['text'] }}</h6>
      </div>
      @endforeach
      @endif
      </div>
    <div class="flex flex-wrap justify-center lg:items-end -mx-4">
      <div class="w-full sm:w-1/2 lg:w-1/3 xl:flex-1 p-4">
        <div class="h-full bg-(--b-background) border border-(--b-text)/20 rounded-3xl pt-10 pb-8 px-12">
          <div class="flex flex-wrap -m-4 mb-5">
            @if ($elements['subtitle'] && filled($data['subtitle']))
            <div class="w-full lg:w-full xl:w-1/2 p-4">
              <h6 class="font-heading text-4xl text-(--b-heading) font-semibold tracking-tight">{{ $data['subtitle'] }}</h6>
            </div>
            @endif
            <div class="w-full lg:w-full xl:w-1/2 p-4">
            </div>
          </div>
          <x-pb::button :pb="$pb" :button="$data['button']" class="inline-flex items-center gap-3 group mr-auto"><x-slot:after><div><div class="w-6 h-6 rounded-full border border-(--b-text)/20 flex items-center justify-center"><svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewbox="0 0 12 12" fill="none"><path fill-rule="evenodd" clip-rule="evenodd" d="M6 1L5.2825 1.6965L9.086 5.5H1V6.5H9.086L5.293 10.293L6 11L11 6L6 1Z" fill="white"></path></svg></div></div></x-slot:after></x-pb::button>
        </div>
      </div>
      <div class="w-full sm:w-1/2 lg:w-1/3 xl:max-w-sm p-4">
        <div class="h-full lg:h-auto flex flex-col justify-center bg-(--b-background) border border-(--b-text)/20 rounded-3xl py-12 px-9">
          @if ($elements['image'])
          @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'mx-auto w-16 h-16 object-cover mb-5 rounded-2xl', 'placeholderClass' => 'mx-auto w-16 h-16 object-cover mb-5 rounded-2xl'])
          @endif
          @if ($elements['note'] && filled($data['note']))
          <h6 class="font-heading text-center text-4xl text-(--b-heading) font-semibold tracking-tight">{{ $data['note'] }}</h6>
          @endif
        </div>
      </div>
      <div class="w-full lg:w-1/3 xl:flex-1 p-4">
        <div class="h-full bg-(--b-background) border border-(--b-text)/20 rounded-3xl pt-10 pb-8 px-12">
          <div class="flex flex-wrap -m-4 mb-5">
            @if ($elements['extra_text'] && filled($data['extra_text']))
            <div class="w-full sm:w-1/2 lg:w-full xl:w-1/2 p-4">
              <h6 class="font-heading text-4xl text-(--b-heading) font-semibold tracking-tight">{{ $data['extra_text'] }}</h6>
            </div>
            @endif
            @if ($elements['image_2'])
            <div class="w-full sm:w-1/2 lg:w-full xl:w-1/2 p-4">
              @include('page-builder.partials.image', ['image' => $data['image_2'], 'class' => 'mx-auto w-36 h-28 object-cover sm:mr-0 lg:mx-auto xl:mr-0', 'placeholderClass' => 'mx-auto w-36 h-28 object-cover sm:mr-0 lg:mx-auto xl:mr-0'])
            </div>
            @endif
          </div>
          @if ($elements['secondary_button'])
          <x-pb::button :pb="$pb" :button="$data['secondary_button']" class="inline-flex items-center gap-3 group mr-auto"><x-slot:after><div><div class="w-6 h-6 rounded-full border border-(--b-text)/20 flex items-center justify-center"><svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewbox="0 0 12 12" fill="none"><path fill-rule="evenodd" clip-rule="evenodd" d="M6 1L5.2825 1.6965L9.086 5.5H1V6.5H9.086L5.293 10.293L6 11L11 6L6 1Z" fill="white"></path></svg></div></div></x-slot:after></x-pb::button>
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
              <h6 class="font-heading text-(--b-heading) font-semibold w-40 tracking-tight">{{ $data['extra_text_2'] }}</h6>
              @endif
              @if ($elements['image_3'])
              @include('page-builder.partials.image', ['image' => $data['image_3'], 'class' => 'object-cover w-20 h-20 rounded-full', 'placeholderClass' => 'object-cover w-20 h-20 rounded-full'])
              @endif
            </div>
          </div>
        </div>
      </div>
      <div class="w-full sm:w-1/2 lg:w-1/2 xl:w-5/12 2xl:w-4/12 p-4">
        <div class="bg-(--b-background) border border-(--b-text)/20 rounded-3xl py-8 px-12 max-w-md lg:max-w-none mx-auto flex flex-col items-center h-full">
          @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
          <h2 class="font-heding text-center text-(--b-heading) text-xl font-semibold mb-7 tracking-tight">{{ $data['extra_text_3'] }}</h2>
          @endif
          <div class="flex lg:items-center justify-between flex-wrap -m-2">
            <div class="w-full sm:w-1/2 p-2">
              <div class="pt-6 pb-5 px-4 bg-(--b-surface) rounded-3xl">
                @if ($elements['image_4'])
                @include('page-builder.partials.image', ['image' => $data['image_4'], 'class' => 'mb-3 w-14 h-14 object-cover rounded-full', 'placeholderClass' => 'mb-3 w-14 h-14 object-cover rounded-full'])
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
            <div class="w-full sm:w-1/2 p-2">
              <div class="flex flex-wrap sm:justify-end -m-2">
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
      <div class="w-full lg:w-3/12 p-4">
        <div class="rounded-3xl relative overflow-hidden h-full py-14 px-10">
          @if ($elements['background_2'] && ($background2Url = $pb->image($data['background_2'])))
          <img src="{{ $background2Url }}" alt="" class="absolute top-0 left-0 object-cover w-full h-full" aria-hidden="true">
          <div class="absolute inset-0 bg-(--b-background)/60" aria-hidden="true"></div>
          @endif
          <div class="relative z-10">
            @if ($elements['image_5'])
            <div class="flex justify-center mb-2">
              @include('page-builder.partials.image', ['image' => $data['image_5'], 'class' => 'w-14 h-14 object-cover rounded-full', 'placeholderClass' => 'w-14 h-14 object-cover rounded-full'])
            </div>
            @endif
            @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
            <h5 class="font-heading text-center text-5xl sm:text-7xl font-semibold mb-2 tracking-tight text-(--b-heading)">{{ $data['extra_text_5'] }}</h5>
            @endif
            @if ($elements['link'])
            <div class="flex justify-center">@include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'inline-flex text-(--b-background) hover:text-(--b-text) transition duration-200 font-semibold tracking-tight'])</div>
            @endif
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
