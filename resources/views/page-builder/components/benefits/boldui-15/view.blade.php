<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="max-w-md mx-auto mb-20 text-center">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="pb-eyebrow text-(--b-accent)">{{ $data['badge'] }}</span>
      @endif
      <h2 class="pb-title mt-6 mb-6 text-(--b-heading) uppercase">{{ $data['title'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="pb-lead text-(--b-text)">{{ $data['subtitle'] }}</p>
      @endif
    </div>
    @if ($elements['images'] && filled($data['images']))
    <div class="flex flex-wrap -mx-4">
      @foreach ($data['images'] as $item)
      <div class="relative w-full md:w-1/3 px-4">
        <div class="h-52 w-52 transform rotate-45">
          @include('page-builder.partials.image', ['image' => $item['image'], 'role' => 'photo', 'frame' => 'w-full h-full'])
        </div>
      </div>
      @endforeach
      </div>
    @endif
  </div>
</div>
