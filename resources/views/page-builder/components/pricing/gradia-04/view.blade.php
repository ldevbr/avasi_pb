<div class="relative overflow-hidden overflow-x-clip">
  <div class="relative z-10 container mx-auto px-4">
    <div class="mb-20 max-w-xl mx-auto">
      <h2 class="mb-5 font-heading font-bold text-6xl sm:text-7xl text-(--b-heading) text-center">{{ $data['title'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="text-(--b-text) text-base text-center">{{ $data['subtitle'] }}</p>
      @endif
    </div>
    <div class="flex flex-wrap -m-7">
      @foreach ($data['plans'] as $item)
      <div class="w-full md:w-1/3 p-7">
        <div class="h-full p-8 border border-(--b-text)/20 rounded-10">
          <div class="flex flex-wrap justify-between border-b border-(--b-text)/20 pb-7 mb-7">
            <div class="w-full xl:w-auto">
              <h3 class="font-heading font-bold text-2xl text-(--b-heading)">{{ $item['name'] }}</h3>
            </div>
            <div class="w-full xl:w-auto xl:text-right">
              <h3 class="mb-0.5 font-heading font-bold text-2xl text-(--b-heading)">{{ $item['price'] }}</h3>
              <p class="text-sm text-(--b-text)">{{ $item['period'] }}</p>
            </div>
          </div>
          <ul class="mb-8">
            @foreach ($pb->lines($item['features']) as $line)
            <li class="flex items-center font-heading mb-4 font-medium text-base text-(--b-heading)">
              <p>{{ $line }}</p>
            </li>
            @endforeach
            </ul>
          <span class="group relative mb-3 w-full md:w-auto font-heading font-semibold text-xs text-(--b-background) uppercase tracking-px overflow-hidden rounded-md">
            <div class="px-9 py-4 bg-(--b-heading) hover:bg-(--b-heading) overflow-hidden rounded-md text-(--b-background)">
              <p class="relative z-10 group-hover:text-(--b-background)/50">{{ $item['text'] }}</p>
            </div>
          </span>
          <p class="text-sm text-(--b-text)">{{ $item['extra_text'] }}</p>
        </div>
      </div>
      @endforeach
      <div class="w-full md:w-1/3 p-7">
        <div class="h-full p-0.5 bg-gradient-cyan2 border border-(--b-text)/20 rounded-10">
          <div class="p-8 bg-(--b-heading) rounded-10 text-(--b-background)">
            <div class="flex flex-wrap justify-between border-b border-(--b-background)/20 pb-7 mb-7">
              @if ($elements['extra_text'] && filled($data['extra_text']))
              <div class="w-full xl:w-auto">
                <h3 class="font-heading font-bold text-2xl text-(--b-background)">{{ $data['extra_text'] }}</h3>
              </div>
              @endif
              <div class="w-full xl:w-auto xl:text-right">
                @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
                <h3 class="mb-0.5 font-heading font-bold text-2xl text-(--b-background)">{{ $data['extra_text_2'] }}</h3>
                @endif
                @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
                <p class="text-sm text-(--b-background)/70">{{ $data['extra_text_3'] }}</p>
                @endif
              </div>
            </div>
            @if ($elements['items'] && filled($data['items']))
            <ul class="mb-8">
              @foreach ($data['items'] as $item)
              <li class="flex items-center font-heading mb-4 font-medium text-base text-(--b-background)">
                <p>{{ $item['text'] }}</p>
              </li>
              @endforeach
              </ul>
            @endif
            @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
            <span class="group relative mb-3 w-full md:w-auto font-heading font-semibold text-xs text-(--b-background)/50 uppercase tracking-px overflow-hidden rounded-md">
              <div class="px-9 py-4 bg-(--b-surface) hover:bg-(--b-surface) overflow-hidden rounded-md">
                <p class="relative z-10 group-hover:text-(--b-background)">{{ $data['extra_text_4'] }}</p>
              </div>
            </span>
            @endif
            @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
            <p class="text-sm text-(--b-background)">{{ $data['extra_text_5'] }}</p>
            @endif
          </div>
        </div>
      </div>
      </div>
  </div>
</div>
