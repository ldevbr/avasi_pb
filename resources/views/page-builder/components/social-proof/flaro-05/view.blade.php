<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-wrap justify-center">
      @foreach ($data['logos'] as $item)
      <div class="w-auto">
        @include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'h-10 w-32'])
      </div>
      @endforeach
      </div>
    <h2 class="pb-title mb-6 text-center md:max-w-2xl mx-auto text-(--b-heading)">{{ $data['title'] }}</h2>
    @if ($elements['subtitle'] && filled($data['subtitle']))
    <p class="pb-lead text-(--b-text) text-center md:max-w-lg mx-auto">{{ $data['subtitle'] }}</p>
    @endif
  </div>
</div>
