<div class="relative overflow-hidden overflow-x-clip">
  <div class="pb-container relative">
    <div class="relative">
      <div class="max-w-4xl mx-auto text-center mb-16">
        <h2 class="pb-title text-(--b-heading) mb-3">{{ $data['title'] }}</h2>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="pb-lead max-w-md mx-auto text-(--b-text)">{{ $data['subtitle'] }}</p>
        @endif
      </div>
      @if ($elements['stats'] && filled($data['stats']))
      <div class="pb-container max-w-sm">
        <div class="flex flex-wrap -mx-4">
          @foreach ($data['stats'] as $item)
          <div class="w-full lg:w-1/2 px-4 mb-8 lg:mb-0">
            <div class="pb-card h-full p-8 overflow-hidden bg-(--b-heading)/10">
              @include('page-builder.partials.image', ['image' => $item['image'], 'role' => 'photo', 'frame' => 'block mb-32 w-full aspect-[4/3] max-h-[40rem]'])
              <h3 class="pb-stat text-(--b-heading)">{{ $item['value'] }}</h3>
              <span class="text-(--b-heading)">{{ $item['label'] }}</span>
              <p class="text-sm max-w-xs text-(--b-heading)">{{ $item['extra_text'] }}</p>
            </div>
          </div>
          @endforeach
          </div>
      </div>
      @endif
    </div>
  </div>
</div>
