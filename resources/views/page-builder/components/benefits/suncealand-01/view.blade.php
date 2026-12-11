<div class="overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto mb-20">
    <div class="text-center mb-24 md:mb-32">
      <div class="inline-flex items-center mb-8">
        <span class="block w-2 h-2 mr-2 rounded-full bg-(--b-accent)"></span>
        @if ($elements['badge'] && filled($data['badge']))
        <span class="uppercase text-sm text-(--b-heading) font-medium">{{ $data['badge'] }}</span>
        @endif
      </div>
      <h1 class="text-5xl sm:text-7xl md:text-8xl font-heading font-semibold text-(--b-heading)">{{ $data['title'] }}</h1>
    </div>
    <div class="flex flex-wrap -mx-4">
      @if ($elements['image'])
      <div class="w-full lg:w-1/2 px-4 mb-20 lg:mb-0">
        <div>
          @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'w-full max-w-lg 2xl:max-w-2xl mx-auto', 'placeholderClass' => 'w-full max-w-lg 2xl:max-w-2xl mx-auto aspect-[4/3]'])
        </div>
      </div>
      @endif
      <div class="w-full lg:w-1/2 px-4 2xl:pt-16">
        <div class="relative max-w-lg mx-auto 2xl:mx-0 2xl:max-w-2xl mb-12 md:mb-16 px-7 pb-12 pt-9 border border-(--b-text)/20 rounded-xl">
          <div class="flex">
            <span class="shrink-0 inline-block mt-4 mr-8 w-3 h-3 bg-(--b-accent) rounded-full"></span>
            <div>
              @if ($elements['subtitle'] && filled($data['subtitle']))
              <h4 class="font-heading text-3xl sm:text-4xl text-(--b-heading) font-semibold mb-6">{{ $data['subtitle'] }}</h4>
              @endif
              @if ($elements['extra_text'] && filled($data['extra_text']))
              <p class="text-(--b-heading)">{{ $data['extra_text'] }}</p>
              @endif
            </div>
          </div>
        </div>
        @foreach ($data['benefits'] as $item)
        <div class="max-w-lg mx-auto 2xl:mx-0 2xl:max-w-2xl mb-12 md:mb-20 px-7">
          <div class="flex">
            <span class="shrink-0 inline-block mt-4 mr-8 w-3 h-3 bg-(--b-accent) rounded-full"></span>
            <div>
              <h4 class="font-heading text-3xl sm:text-4xl text-(--b-heading) font-semibold">{{ $item['title'] }}</h4>
            </div>
          </div>
        </div>
        @endforeach
        </div>
    </div>
  </div>
  <div class="relative pt-16 pb-18">
    <div class="container px-4 mx-auto">
      <div class="relative flex items-center justify-between">
        <span class="relative shrink-0 inline-block mr-8 md:mr-20 lg:mr-40 uppercase text-sm font-medium">
          @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
          <span class="absolute top-0 left-0 text-(--b-heading)">{{ $data['extra_text_2'] }}</span>
          @endif
          @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
          <span class="bg-clip-text bg-linear-to-br from-(--b-accent) to-(--b-heading) text-transparent relative z-10 animate-pulse">{{ $data['extra_text_3'] }}</span>
          @endif
        </span>
        <span class="relative shrink-0 inline-block mr-8 md:mr-20 lg:mr-40 uppercase text-sm font-medium">
          @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
          <span class="absolute top-0 left-0 text-(--b-heading)">{{ $data['extra_text_4'] }}</span>
          @endif
          @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
          <span class="bg-clip-text bg-linear-to-br from-(--b-accent) to-(--b-heading) text-transparent relative z-10 animate-pulse">{{ $data['extra_text_5'] }}</span>
          @endif
        </span>
        <span class="relative shrink-0 inline-block mr-8 md:mr-20 lg:mr-40 uppercase text-sm font-medium">
          @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
          <span class="absolute top-0 left-0 text-(--b-heading)">{{ $data['extra_text_6'] }}</span>
          @endif
          @if ($elements['extra_text_7'] && filled($data['extra_text_7']))
          <span class="bg-clip-text bg-linear-to-br from-(--b-accent) to-(--b-heading) text-transparent relative z-10 animate-pulse">{{ $data['extra_text_7'] }}</span>
          @endif
        </span>
        <span class="relative shrink-0 inline-block mr-8 md:mr-20 lg:mr-40 uppercase text-sm font-medium">
          @if ($elements['extra_text_8'] && filled($data['extra_text_8']))
          <span class="absolute top-0 left-0 text-(--b-heading)">{{ $data['extra_text_8'] }}</span>
          @endif
          @if ($elements['extra_text_9'] && filled($data['extra_text_9']))
          <span class="bg-clip-text bg-linear-to-br from-(--b-accent) to-(--b-heading) text-transparent relative z-10 animate-pulse">{{ $data['extra_text_9'] }}</span>
          @endif
        </span>
        <span class="relative shrink-0 inline-block mr-8 md:mr-20 lg:mr-40 uppercase text-sm font-medium">
          @if ($elements['extra_text_10'] && filled($data['extra_text_10']))
          <span class="absolute top-0 left-0 text-(--b-heading)">{{ $data['extra_text_10'] }}</span>
          @endif
          @if ($elements['extra_text_11'] && filled($data['extra_text_11']))
          <span class="bg-clip-text bg-linear-to-br from-(--b-accent) to-(--b-heading) text-transparent relative z-10 animate-pulse">{{ $data['extra_text_11'] }}</span>
          @endif
        </span>
        <span class="relative shrink-0 inline-block uppercase text-sm font-medium">
          @if ($elements['extra_text_12'] && filled($data['extra_text_12']))
          <span class="absolute top-0 left-0 text-(--b-heading)">{{ $data['extra_text_12'] }}</span>
          @endif
          @if ($elements['extra_text_13'] && filled($data['extra_text_13']))
          <span class="bg-clip-text bg-linear-to-br from-(--b-accent) to-(--b-heading) text-transparent relative z-10 animate-pulse">{{ $data['extra_text_13'] }}</span>
          @endif
        </span>
      </div>
    </div>
  </div>
</div>
