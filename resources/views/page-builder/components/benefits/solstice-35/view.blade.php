<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="flex items-end justify-between flex-wrap gap-4 mb-16">
      <div>
        @foreach ($data['benefits'] as $item)
        <p class="pb-heading uppercase text-(--b-accent) mb-6">{{ $item['title'] }}</p>
        @endforeach
        <h1 class="pb-title mb-6 text-(--b-heading)">{{ $data['title'] }}</h1>
        </div>
      @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary w-full sm:w-auto shadow-sm'])
    </div>
    @if ($elements['image'])
    @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'w-full aspect-[4/3] max-h-[40rem]'])
    @endif
  </div>
</div>
