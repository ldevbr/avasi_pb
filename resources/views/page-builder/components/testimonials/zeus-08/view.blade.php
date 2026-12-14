<div class="relative overflow-x-clip">
  <div class="pb-container">
    <div class="max-w-2xl mx-auto mb-12 lg:mb-20 text-center">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="pb-eyebrow text-(--b-accent)">{{ $data['badge'] }}</span>
      @endif
      <h2 class="pb-title mt-8 mb-10 text-(--b-heading)">{{ $data['title'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="pb-lead text-(--b-text)">{{ $data['subtitle'] }}</p>
      @endif
    </div>
    <div class="flex flex-wrap items-center justify-around -m-3">
      @foreach ($data['testimonials'] as $item)
      <div class="w-full md:w-1/2 lg:w-1/3 p-3">
        <div class="pb-card border p-6">
          <p class="pb-quote mb-10">{{ $item['quote'] }}</p>
          @include('page-builder.partials.image', ['image' => $item['avatar'], 'role' => 'avatar', 'frame' => 'mb-6 h-12 w-12 rounded-full'])
          <p class="pb-heading mb-2">{{ $item['name'] }}</p>
          <p class="text-(--b-text)">{{ $item['role'] }}</p>
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
