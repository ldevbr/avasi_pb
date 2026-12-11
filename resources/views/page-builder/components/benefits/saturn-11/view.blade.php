<div class="relative overflow-hidden overflow-x-clip">
  <div class="relative container px-4 mx-auto">
    <div class="max-w-7xl mx-auto">
      <div class="flex flex-wrap items-center -mx-4">
        <div class="w-full lg:w-1/2 px-4 order-last lg:order-first">
          <div class="relative pb-20 lg:pb-0">
            <div class="absolute top-0 left-0 -mt-8 md:mt-9 inline-flex p-4 bg-(--b-background) rounded-3xl shadow-xl">
              @if ($elements['avatars'] && filled($data['avatars']))
              @foreach ($data['avatars'] as $item)
              <div>
                @include('page-builder.partials.image', ['image' => $item['avatar'], 'class' => '', 'placeholderClass' => 'size-10 rounded-full'])
              </div>
              @endforeach
              @endif
              <div class="mx-3">
                @if ($elements['badge'] && filled($data['badge']))
                <span class="font-semibold">{{ $data['badge'] }}</span>
                @endif
                @if ($elements['extra_text'] && filled($data['extra_text']))
                <span class="block text-sm text-(--b-text)">{{ $data['extra_text'] }}</span>
                @endif
              </div>
              </div>
            <div class="absolute bottom-0 right-0 max-w-xs lg:-mb-16">
              <div class="px-6 pt-6 pb-6 lg:pr-16 bg-(--b-background) rounded-3xl shadow-xl">
                @foreach ($data['benefits'] as $item)
                <div class="inline-flex mb-6">
                  <div class="flex items-center justify-center w-12 h-12 rounded-full bg-(--b-accent)/10">
                    @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'w-full', 'placeholderClass' => 'w-full aspect-[4/3]'])
                  </div>
                  <div class="mx-3">
                    <span class="text-sm font-semibold">{{ $item['title'] }}</span>
                    <span class="block text-xs text-(--b-text)">{{ $item['text'] }}</span>
                  </div>
                </div>
                @endforeach
                </div>
            </div>
            @if ($elements['image'])
            @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'mx-auto w-full', 'placeholderClass' => 'mx-auto w-full aspect-[4/3]'])
            @endif
          </div>
        </div>
        <div class="w-full lg:w-1/2 px-4 mb-24 lg:mb-0">
          <div class="max-w-lg mx-auto lg:mr-0">
            @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
            <span class="inline-block py-1 px-3 mb-4 text-xs font-semibold text-(--b-accent) bg-(--b-accent)/10 rounded-full">{{ $data['extra_text_2'] }}</span>
            @endif
            <h1 class="font-heading text-5xl sm:text-6xl font-bold text-(--b-heading) mb-6">{{ $data['title'] }}</h1>
            @if ($elements['items'] && filled($data['items']))
            @foreach ($data['items'] as $item)
            <p class="text-lg font-semibold mb-6">{{ $item['text'] }}</p>
            @endforeach
            @endif
            </div>
        </div>
      </div>
    </div>
  </div>
</div>
