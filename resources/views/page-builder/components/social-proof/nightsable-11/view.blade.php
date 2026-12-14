<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="mb-20 md:max-w-4xl text-center mx-auto">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="pb-eyebrow inline-block mb-4 text-(--b-accent)">{{ $data['badge'] }}</span>
      @endif
      <h2 class="pb-title text-(--b-heading)">{{ $data['title'] }}</h2>
    </div>
    <div class="pb-container">
      <div class="flex flex-wrap -m-3">
        @foreach ($data['logos'] as $item)
        <div class="p-3 w-full md:w-1/2 lg:w-1/5">
          <div class="pb-card relative flex items-center justify-center border border-(--b-text)/20 overflow-hidden">
            @include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'relative h-10 w-32'])
          </div>
        </div>
        @endforeach
        </div>
    </div>
  </div>
</div>
