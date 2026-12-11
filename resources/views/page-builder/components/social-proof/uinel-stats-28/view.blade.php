<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap -mx-4 xl:-mx-8">
      <div class="w-full sm:w-1/2 lg:w-1/3 px-4 xl:px-8 mb-8 lg:mb-0">
        <div class="flex flex-col h-full bg-(--b-background) rounded-2xl">
          <div class="h-full border-b border-(--b-text)/20">
            <div class="px-8 pt-8 pb-12">
              <div class="flex items-center justify-end mb-2">
                <span class="mr-2 bg-(--b-accent)/10 p-1 rounded-full">
                    <div class="w-2 h-2 bg-(--b-accent) rounded-full"></div>
                </span>
                <span class="mr-3 bg-(--b-surface) w-1 h-1 rounded-full">
                    <div class="w-2 h-2 bg-transparent rounded-full"></div>
                </span>
                <span class="mr-3 bg-(--b-surface) w-1 h-1 rounded-full">
                    <div class="w-2 h-2 bg-transparent rounded-full"></div>
                </span>
                <span class="bg-(--b-surface) w-1 h-1 rounded-full">
                    <div class="w-2 h-2 bg-transparent rounded-full"></div>
                </span>
              </div>
              <h2 class="mb-5 text-(--b-accent) font-heading font-medium">{{ $data['title'] }}</h2>
              @if ($elements['items'] && filled($data['items']))
              <div class="overflow-hidden">
                <div class="mb-8 flex overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
                    @foreach ($data['items'] as $item)
                    <div class="shrink-0 w-full snap-start">
                        <h3 class="mb-4 text-3xl font-heading font-medium text-(--b-heading)">{{ $item['title'] }}</h3>
                        <p class="text-(--b-text)">{{ $item['text'] }}</p>
                    </div>
                    @endforeach
                    </div>
              </div>
              @endif
            </div>
          </div>
          <div class="xl:flex xl:items-center xl:justify-between px-8 py-8">
            <div class="mb-6 xl:mb-0">
              @if ($elements['subtitle'] && filled($data['subtitle']))
              <p class="text-sm mb-2 font-heading font-medium trackingr-tighter">{{ $data['subtitle'] }}</p>
              @endif
              @if ($elements['extra_text'] && filled($data['extra_text']))
              <div class="inline-block px-6 py-1 leading-7 font-bold tracking-tight text-(--b-accent) bg-(--b-accent)/10 rounded-full">{{ $data['extra_text'] }}</div>
              @endif
            </div>
            <div class="w-full xl:max-w-max">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn block py-4 px-7 w-full text-lg leading-3 font-medium tracking-tighter font-heading text-center'])</div>
          </div>
        </div>
      </div>
      <div class="w-full sm:w-1/2 lg:w-1/3 px-4 xl:px-8 mb-8 lg:mb-0">
        <div class="flex flex-col h-full bg-(--b-background) rounded-2xl">
          <div class="h-full border-b border-(--b-text)/20">
            <div class="px-8 pt-8 pb-12">
              <div class="flex items-center justify-end mb-2">
                <span class="mr-2 bg-(--b-accent)/10 p-1 rounded-full">
                    <div class="w-2 h-2 bg-(--b-accent) rounded-full"></div>
                </span>
                <span class="mr-3 bg-(--b-surface) w-1 h-1 rounded-full">
                    <div class="w-2 h-2 bg-transparent rounded-full"></div>
                </span>
                <span class="mr-3 bg-(--b-surface) w-1 h-1 rounded-full">
                    <div class="w-2 h-2 bg-transparent rounded-full"></div>
                </span>
                <span class="bg-(--b-surface) w-1 h-1 rounded-full">
                    <div class="w-2 h-2 bg-transparent rounded-full"></div>
                </span>
              </div>
              @if ($elements['note'] && filled($data['note']))
              <h2 class="mb-5 text-(--b-accent) font-heading font-medium">{{ $data['note'] }}</h2>
              @endif
              @if ($elements['items_2'] && filled($data['items_2']))
              <div class="overflow-hidden">
                <div class="mb-8 flex overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
                    @foreach ($data['items_2'] as $item)
                    <div class="shrink-0 w-full snap-start">
                        <h3 class="mb-4 text-3xl font-heading font-medium text-(--b-heading)">{{ $item['title'] }}</h3>
                        <p class="flex flex-items text-(--b-text)">
                          <span>{{ $item['text'] }}</span>
                        </p>
                    </div>
                    @endforeach
                    </div>
              </div>
              @endif
            </div>
          </div>
          <div class="xl:flex xl:items-center xl:justify-between px-8 py-8">
            <div class="mb-6 xl:mb-0">
              @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
              <p class="text-sm mb-2 font-heading font-medium trackingr-tighter">{{ $data['extra_text_2'] }}</p>
              @endif
              @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
              <div class="inline-block px-6 py-1 leading-7 font-bold tracking-tight text-(--b-accent) bg-(--b-accent)/10 rounded-full">{{ $data['extra_text_3'] }}</div>
              @endif
            </div>
            @if ($elements['secondary_button'])
            <div class="w-full xl:max-w-max">@include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn block py-4 px-7 w-full text-lg leading-3 font-medium tracking-tighter font-heading text-center'])</div>
            @endif
          </div>
        </div>
      </div>
      <div class="w-full lg:w-1/3 px-4 xl:px-8">
        <div class="px-8 py-8 h-full bg-(--b-background) rounded-2xl">
          <div class="text-right">
            <span class="inline-block text-(--b-accent) hover:text-(--b-accent)">
              <svg width="13" height="3" viewbox="0 0 13 3" fill="none" xmlns="http://www.w3.org/2000/svg"><circle opacity="0.8" cx="1.5" cy="1.5" r="1.5" fill="currentColor"></circle><circle opacity="0.8" cx="6.5" cy="1.5" r="1.5" fill="currentColor"></circle><circle opacity="0.8" cx="11.5" cy="1.5" r="1.5" fill="currentColor"></circle></svg>
            </span>
          </div>
          @if ($elements['image'])
          @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'mx-auto mb-10 w-full', 'placeholderClass' => 'mx-auto mb-10 w-full aspect-[4/3]'])
          @endif
          <div class="flex flex-col items-center text-center">
            @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
            <h2 class="mb-5 text-xl font-heading font-medium text-(--b-heading)">{{ $data['extra_text_4'] }}</h2>
            @endif
            @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
            <p class="mb-11 text-(--b-text) font-heading">{{ $data['extra_text_5'] }}</p>
            @endif
            @if ($elements['link'])
            <div class="w-full xl:max-w-max">@include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'pb-btn block py-4 px-7 w-full text-lg leading-3 font-medium tracking-tighter font-heading text-center'])</div>
            @endif
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
