<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="pb-container">
      <div class="max-w-2xl mx-auto mb-16 text-center">
        @if ($elements['badge'] && filled($data['badge']))
        <span class="pb-eyebrow inline-block mb-5 text-(--b-accent)">{{ $data['badge'] }}</span>
        @endif
        <h2 class="pb-title text-(--b-heading) mb-8">{{ $data['title'] }}</h2>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="pb-lead text-(--b-heading)">{{ $data['subtitle'] }}</p>
        @endif
      </div>
      <div class="flex flex-wrap -mx-4 -mb-8">
        @foreach ($data['testimonials'] as $item)
        <div class="w-full md:w-1/2 lg:w-1/3 px-4 mb-8">
          <div class="pb-card max-w-md mx-auto h-full p-8 bg-(--b-heading) border-2 border-(--b-text)/20 shadow-sm text-(--b-background)">
            <p class="pb-quote mb-8 text-(--b-background)">{{ $item['quote'] }}</p>
            <div>
              @include('page-builder.partials.image', ['image' => $item['avatar'], 'role' => 'avatar', 'frame' => 'w-12 h-12 mb-3 rounded-full border-2 border-(--b-text)/20 shadow-sm'])
              <h5 class="pb-heading mb-1 text-(--b-background)">{{ $item['name'] }}</h5>
              <span>{{ $item['role'] }}</span>
            </div>
          </div>
        </div>
        @endforeach
        </div>
    </div>
  </div>
</div>
