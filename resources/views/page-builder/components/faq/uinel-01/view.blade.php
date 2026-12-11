<div class="font-medium overflow-x-clip">
  <div class="container px-4 mx-auto">
    @if ($elements['badge'] && filled($data['badge']))
    <span class="block mb-9 uppercase tracking-widest text-xs leading-4">{{ $data['badge'] }}</span>
    @endif
    <h2 class="mb-20 xl:mb-24 font-heading text-9xl md:text-9xl xl:text-9xl leading-tight text-(--b-heading)">{{ $data['title'] }}</h2>
    @if ($elements['items'] && filled($data['items']))
    <div class="relative flex justify-between md:hidden mb-16">
      @foreach ($data['items'] as $item)
      <div class="relative w-12 h-12 bg-(--b-heading) z-10 rounded-full text-(--b-background)">
        <span class="absolute left-1/2 top-1/2 transform -translate-x-1/2 -translate-y-1/2 font-bold text-2xl">{{ $item['text'] }}</span>
      </div>
      @endforeach
      </div>
    @endif
    <div class="flex mx-auto max-w-max">
      @if ($elements['items_2'] && filled($data['items_2']))
      <div class="relative md:top-12 md:flex md:flex-col mr-12 hidden">
        @foreach ($data['items_2'] as $item)
        <div class="relative mb-44 lg:mb-32 w-12 h-12 bg-(--b-heading) z-10 rounded-full text-(--b-background)">
          <span class="absolute font-bold text-2xl left-1/2 top-1/2 transform -translate-x-1/2 -translate-y-1/2">{{ $item['text'] }}</span>
        </div>
        @endforeach
        </div>
      @endif
      <div class="max-w-max">
        <span class="px-8 md:px-14 py-9 mb-12 bg-(--b-heading) max-w-max rounded-3xl text-(--b-background)">
          <div class="flex justify-between items-center">
              @if ($elements['subtitle'] && filled($data['subtitle']))
              <h2 class="font-heading text-3xl md:text-5xl xl:text-8xl leading-tighter text-(--b-heading)">{{ $data['subtitle'] }}</h2>
              @endif
              <span class="inline-block transform ml-10">
              </span>
          </div>
          @if ($elements['extra_text'] && filled($data['extra_text']))
          <div class="overflow-hidden h-0 duration-500">
              <p class="text-lg text-left font-normal leading-6 mt-5">{{ $data['extra_text'] }}</p>
          </div>
          @endif
        </span>
        <span class="mt-9 px-8 md:px-14 mb-9 md:mb-16 xl:mb-9 max-w-max">
          <div class="flex justify-between items-center">
            @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
            <h2 class="font-heading text-3xl md:text-5xl xl:text-8xl leading-tighter text-(--b-heading)">{{ $data['extra_text_2'] }}</h2>
            @endif
            <span class="inline-block transform ml-10">
            </span>
        </div>
        @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
        <div class="overflow-hidden h-0 duration-500">
            <p class="text-lg text-left font-normal leading-6 mt-5">{{ $data['extra_text_3'] }}</p>
        </div>
        @endif
        </span>
        <span class="mb-28 px-8 md:px-14 max-w-max">
          <div class="flex justify-between items-center">
            @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
            <h2 class="font-heading text-3xl md:text-5xl xl:text-8xl leading-tighter text-(--b-heading)">{{ $data['extra_text_4'] }}</h2>
            @endif
            <span class="inline-block transform ml-10">
            </span>
          </div>
          @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
          <div class="overflow-hidden h-0 duration-500">
            <p class="text-lg text-left font-normal leading-6 mt-5">{{ $data['extra_text_5'] }}</p>
          </div>
          @endif
        </span>
        <div class="flex justify-center">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-block py-5 px-10 text-xl leading-6 font-medium tracking-tighter font-heading'])</div>
      </div>
    </div>
  </div>
</div>
