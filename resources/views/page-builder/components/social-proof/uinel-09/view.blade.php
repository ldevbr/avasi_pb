<div class="overflow-x-clip">
  <div class="pb-container">
    @if ($elements['badge'] && filled($data['badge']))
    <span class="pb-eyebrow mb-9 block text-center text-(--b-text)">{{ $data['badge'] }}</span>
    @endif
    <h2 class="pb-title mb-16 text-center text-(--b-heading)">{{ $data['title'] }}</h2>
    @if ($elements['items'] && filled($data['items']))
    <div class="flex flex-wrap -mx-2">
      @foreach ($data['items'] as $item)
      <div class="w-full md:w-1/2 lg:w-1/4 xl:w-1/5 px-2 mb-6 xl:mb-0">
        <div class="flex items-center py-4 px-5 bg-(--b-surface)/20 rounded-full">
          <div class="pb-card flex items-center justify-center bg-(--b-heading) w-16 h-16 shadow-xs text-(--b-background)">
            @include('page-builder.partials.image', ['image' => $item['image'], 'role' => 'photo', 'frame' => 'h-8 w-full'])
          </div>
          <p class="ml-6 text-(--b-heading)/70">{{ $item['text'] }}</p>
        </div>
      </div>
      @endforeach
      </div>
    @endif
  </div>
</div>
