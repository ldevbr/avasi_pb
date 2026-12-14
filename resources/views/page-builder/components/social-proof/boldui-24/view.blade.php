<div class="overflow-x-hidden overflow-x-clip">
  <div class="pb-container mb-16">
    <div class="max-w-xl mx-auto text-center">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="pb-eyebrow text-(--b-accent)">{{ $data['badge'] }}</span>
      @endif
      <h2 class="pb-title mt-6 text-(--b-heading) uppercase">{{ $data['title'] }}</h2>
    </div>
  </div>
  <div class="flex flex-wrap">
    @foreach ($data['logos'] as $item)
    <div class="w-1/2 md:w-1/3 lg:w-1/6 h-40 md:h-60 border">
      <div class="flex h-full items-center justify-center">
        @include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'h-7 w-32'])
      </div>
    </div>
    @endforeach
    </div>
</div>
