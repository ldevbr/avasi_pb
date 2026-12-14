<div class="relative overflow-hidden overflow-x-clip">
  <div class="pb-container relative z-10">
    @if ($elements['badge'] && filled($data['badge']))
    <p class="pb-eyebrow mb-4 text-(--b-heading) text-center">{{ $data['badge'] }}</p>
    @endif
    <h2 class="pb-title mb-24 text-center text-(--b-heading)">{{ $data['title'] }}</h2>
    <div class="flex flex-wrap -m-8">
      @foreach ($data['testimonials'] as $item)
      <div class="w-full md:flex-1 p-8">
        <div class="flex flex-col items-center max-w-lg mx-auto">
          <div class="flex flex-wrap -m-1.5 mb-7">
            <div class="w-auto p-1.5">
              @include('page-builder.partials.image', ['image' => $item['avatar'], 'role' => 'avatar', 'frame' => 'size-12'])
            </div>
            <div class="w-auto p-1.5">
              <h3 class="pb-heading text-(--b-heading)">{{ $item['name'] }}</h3>
              <p class="text-(--b-text)">{{ $item['role'] }}</p>
            </div>
          </div>
          <p class="pb-quote mb-8 text-center">{{ $item['quote'] }}</p>
          @include('page-builder.partials.image', ['image' => $item['avatar_2'], 'role' => 'avatar', 'frame' => 'size-12'])
        </div>
      </div>
      @endforeach
      <div class="hidden md:flex md:items-center md:w-auto">
        <div class="w-px h-28 bg-(--b-surface)"></div>
      </div>
      </div>
  </div>
</div>
