<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="max-w-xl mx-auto mb-20 text-center">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="pb-eyebrow text-(--b-accent)">{{ $data['badge'] }}</span>
      @endif
      <h2 class="pb-title mt-8 text-(--b-heading)">{{ $data['title'] }}</h2>
    </div>
    <div class="flex flex-wrap -m-4">
      @foreach ($data['logos'] as $item)
      <div class="w-full md:w-1/2 lg:w-1/5 p-4">
        <div class="pb-card flex w-full h-32 items-center justify-center bg-(--b-background)">
          @include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'h-16 w-32'])
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
