<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="max-w-lg mx-auto mb-16 text-center">
      <h2 class="pb-title mb-4 text-(--b-heading)">{{ $data['title'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="pb-lead text-(--b-text)">{{ $data['subtitle'] }}</p>
      @endif
    </div>
    <div class="flex flex-wrap -mx-3">
      @foreach ($data['benefits'] as $item)
      <div class="w-1/2 lg:w-1/4 px-3 mb-20">
        @include('page-builder.partials.image', ['image' => $item['image'], 'role' => 'photo', 'frame' => 'w-16 h-16 sm:w-20 sm:h-20 mx-auto mb-4'])
        <h3 class="pb-heading text-center text-(--b-heading)">{{ $item['title'] }}</h3>
      </div>
      @endforeach
      </div>
  </div>
</div>
