<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="max-w-3xl mx-auto mb-12 lg:mb-16 text-center">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="pb-eyebrow text-(--b-accent)">{{ $data['badge'] }}</span>
      @endif
      <h2 class="pb-title mt-8 mb-10 text-(--b-heading)">{{ $data['title'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <div class="max-w-2xl mx-auto">
        <p class="pb-lead text-(--b-text)">{{ $data['subtitle'] }}</p>
      </div>
      @endif
    </div>
    <div class="flex flex-wrap -m-4">
      @foreach ($data['logos'] as $item)
      <div class="w-full md:w-1/3 lg:w-1/6 p-4">
        <div class="py-4 lg:py-8">
          @include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'h-6 mx-auto w-32'])
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
