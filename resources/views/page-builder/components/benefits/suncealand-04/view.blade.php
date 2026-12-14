<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container mb-20 sm:mb-32">
    <div class="text-center mb-24 md:mb-32">
      <div class="inline-flex items-center mb-8">
        <span class="block w-2 h-2 mr-2 rounded-full bg-(--b-accent)"></span>
        @if ($elements['badge'] && filled($data['badge']))
        <span class="pb-eyebrow text-(--b-heading)">{{ $data['badge'] }}</span>
        @endif
      </div>
      <h1 class="pb-title text-(--b-heading)">{{ $data['title'] }}</h1>
    </div>
    <div class="flex flex-wrap items-center xl:items-start -mx-4">
      @foreach ($data['benefits'] as $item)
      <div class="w-full lg:w-1/3 xl:w-1/4 px-4 mb-20 lg:mb-0">
        <div class="max-w-sm mx-auto">
          <div class="flex mb-24 overflow-x-auto snap-x snap-mandatory [scrollbar-width:thin]">
            <span class="shrink-0 inline-block mt-4 mr-8 w-3 h-3 bg-(--b-accent) rounded-full snap-start"></span>
            <div class="snap-start">
              <h4 class="pb-heading text-(--b-heading) mb-8">{{ $item['title'] }}</h4>
              <p class="text-(--b-text)">{{ $item['text'] }}</p>
            </div>
          </div>
          <div class="flex overflow-x-auto snap-x snap-mandatory [scrollbar-width:thin]">
            <span class="shrink-0 inline-block mt-4 mr-8 w-3 h-3 bg-(--b-accent) rounded-full snap-start"></span>
            <div class="snap-start">
              <h4 class="text-(--b-heading) mb-8">{{ $item['extra_text'] }}</h4>
              <p class="text-(--b-text)">{{ $item['extra_text_2'] }}</p>
            </div>
          </div>
        </div>
      </div>
      @endforeach
      @if ($elements['image'])
      <div class="w-full lg:w-1/3 xl:w-2/4 px-4 mb-20 lg:mb-0">
        <div>
          @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'w-full max-w-md xl:max-w-lg mx-auto aspect-[4/3] max-h-[40rem]'])
        </div>
      </div>
      @endif
      </div>
  </div>
  <div class="relative pt-16 pb-18">
    <div class="pb-container">
      <div class="relative flex items-center justify-between">
        <span class="relative shrink-0 inline-block mr-8 md:mr-20 lg:mr-40 uppercase text-sm font-medium">
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <span class="pb-lead absolute top-0 left-0 text-(--b-heading)">{{ $data['subtitle'] }}</span>
          @endif
          @if ($elements['extra_text'] && filled($data['extra_text']))
          <span class="bg-clip-text bg-linear-to-br from-(--b-accent) to-(--b-heading) text-transparent relative z-10 animate-pulse">{{ $data['extra_text'] }}</span>
          @endif
        </span>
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
        <span class="relative shrink-0 inline-block uppercase text-sm font-medium">
          @if ($elements['extra_text_10'] && filled($data['extra_text_10']))
          <span class="absolute top-0 left-0 text-(--b-heading)">{{ $data['extra_text_10'] }}</span>
          @endif
          @if ($elements['extra_text_11'] && filled($data['extra_text_11']))
          <span class="bg-clip-text bg-linear-to-br from-(--b-accent) to-(--b-heading) text-transparent relative z-10 animate-pulse">{{ $data['extra_text_11'] }}</span>
          @endif
        </span>
      </div>
    </div>
  </div>
</div>
