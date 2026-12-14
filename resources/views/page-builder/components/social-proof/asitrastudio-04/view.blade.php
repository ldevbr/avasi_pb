<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="max-w-xl mx-auto text-center">
      <div class="flex items-center justify-center mb-10">
        @foreach ($data['logos'] as $item)
        <div class="mr-6">
          <div class="pb-card inline-flex p-2 w-16 h-16 sm:w-18 sm:h-18 items-center justify-center bg-(--b-background)">
            @include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'h-10 w-32'])
          </div>
        </div>
        @endforeach
        </div>
      <h2 class="pb-title mb-6 text-(--b-heading)">{{ $data['title'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="pb-lead max-w-md mx-auto text-(--b-text)">{{ $data['subtitle'] }}</p>
      @endif
    </div>
  </div>
</div>
