<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="mb-20 md:max-w-4xl text-center mx-auto">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="pb-eyebrow inline-block mb-4 text-(--b-accent)">{{ $data['badge'] }}</span>
      @endif
      <h2 class="pb-title text-(--b-heading)">{{ $data['title'] }}</h2>
    </div>
    <div class="md:max-w-4xl mx-auto">
      <div class="flex flex-wrap items-center justify-center -m-6">
        @foreach ($data['logos'] as $item)
        <div class="w-auto p-6">
          @include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'h-10 w-32'])
        </div>
        @endforeach
        </div>
    </div>
  </div>
</div>
