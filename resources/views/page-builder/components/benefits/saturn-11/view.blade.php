<div class="relative overflow-hidden overflow-x-clip">
  <div class="pb-container relative">
    <div class="pb-container">
      <div class="flex flex-wrap items-center -mx-4">
        <div class="w-full lg:w-1/2 px-4 order-last lg:order-first">
          <div class="relative pb-20 lg:pb-0">
            <div class="pb-card absolute top-0 left-0 -mt-8 md:mt-9 inline-flex p-4 bg-(--b-background) shadow-xl">
              @if ($elements['avatars'] && filled($data['avatars']))
              @foreach ($data['avatars'] as $item)
              <div>
                @include('page-builder.partials.image', ['image' => $item['avatar'], 'role' => 'avatar', 'frame' => 'size-12'])
              </div>
              @endforeach
              @endif
              <div class="mx-3">
                @if ($elements['badge'] && filled($data['badge']))
                <span class="pb-eyebrow">{{ $data['badge'] }}</span>
                @endif
                @if ($elements['extra_text'] && filled($data['extra_text']))
                <span class="text-sm block text-(--b-text)">{{ $data['extra_text'] }}</span>
                @endif
              </div>
              </div>
            <div class="absolute bottom-0 right-0 max-w-xs lg:-mb-16">
              <div class="pb-card px-6 pt-6 pb-6 lg:pr-16 bg-(--b-background) shadow-xl">
                @foreach ($data['benefits'] as $item)
                <div class="inline-flex mb-6">
                  <div class="flex items-center justify-center w-12 h-12 rounded-full bg-(--b-accent)/10">
                    @include('page-builder.partials.image', ['image' => $item['image'], 'role' => 'photo', 'frame' => 'w-full aspect-[4/3] max-h-[40rem]'])
                  </div>
                  <div class="mx-3">
                    <span class="pb-heading">{{ $item['title'] }}</span>
                    <span class="text-sm block text-(--b-text)">{{ $item['text'] }}</span>
                  </div>
                </div>
                @endforeach
                </div>
            </div>
            @if ($elements['image'])
            @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'mx-auto w-full aspect-[4/3] max-h-[40rem]'])
            @endif
          </div>
        </div>
        <div class="w-full lg:w-1/2 px-4 mb-24 lg:mb-0">
          <div class="max-w-lg mx-auto lg:mr-0">
            @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
            <span class="text-sm inline-block py-1 px-3 mb-4 text-(--b-accent) bg-(--b-accent)/10 rounded-full">{{ $data['extra_text_2'] }}</span>
            @endif
            <h1 class="pb-title text-(--b-heading) mb-6">{{ $data['title'] }}</h1>
            @if ($elements['items'] && filled($data['items']))
            @foreach ($data['items'] as $item)
            <p class="mb-6">{{ $item['text'] }}</p>
            @endforeach
            @endif
            </div>
        </div>
      </div>
    </div>
  </div>
</div>
