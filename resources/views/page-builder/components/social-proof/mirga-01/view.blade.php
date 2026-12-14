<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="w-full lg:w-1/2">
      <div class="pb-card bg-(--b-background) py-10 px-12 overflow-hidden">
        @if ($elements['badge'] && filled($data['badge']))
        <span class="pb-eyebrow inline-block text-(--b-text) mb-4">{{ $data['badge'] }}</span>
        @endif
        <h2 class="pb-title mb-20 md:mb-40 max-w-xs text-(--b-heading)">{{ $data['title'] }}</h2>
        <div class="flex items-center -m-7">
          @foreach ($data['logos'] as $item)
          <div class="shrink-0 p-7">
            @include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'h-9 w-32'])
          </div>
          @endforeach
          </div>
      </div>
    </div>
  </div>
</div>
