<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="text-center mb-32">
      <h1 class="pb-title text-(--b-heading)">{{ $data['title'] }}</h1>
    </div>
    <div class="flex flex-wrap -mx-4">
      @if ($elements['image'])
      <div class="w-full lg:w-1/2 px-4 mb-20 lg:mb-0">
        @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'mx-auto h-96 md:h-135 w-full'])
      </div>
      @endif
      <div class="w-full lg:w-1/2 px-4">
        <div class="max-w-xl mx-auto">
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="pb-lead mb-20">{{ $data['subtitle'] }}</p>
          @endif
          <div class="pb-card flex flex-wrap items-center px-12 py-14 mb-5 bg-(--b-background)">
            @if ($elements['extra_text'] && filled($data['extra_text']))
            <div class="w-full xl:w-1/3 mb-8">
              <div class="relative -mt-8">
                <h4 class="relative z-10 text-(--b-heading)">{{ $data['extra_text'] }}</h4>
              </div>
            </div>
            @endif
            @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
            <div class="w-full xl:w-2/3">
              <p class="max-w-xs">{{ $data['extra_text_2'] }}</p>
            </div>
            @endif
          </div>
          @if ($elements['stats'] && filled($data['stats']))
          @foreach ($data['stats'] as $item)
          <div class="pb-card flex flex-wrap items-center px-12 py-14 mb-5 bg-(--b-background)">
            <div class="w-full xl:w-1/3 mb-8">
              <div class="relative -mt-8">
                <h4 class="pb-stat relative z-10 text-(--b-heading)">{{ $item['value'] }}</h4>
              </div>
            </div>
            <div class="w-full xl:w-2/3">
              <p class="max-w-xs">{{ $item['label'] }}</p>
            </div>
          </div>
          @endforeach
          @endif
          </div>
      </div>
    </div>
  </div>
</div>
