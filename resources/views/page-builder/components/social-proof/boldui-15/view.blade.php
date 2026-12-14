<div class="overflow-x-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="mb-8 max-w-xl mx-auto text-center">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="pb-eyebrow text-(--b-accent)">{{ $data['badge'] }}</span>
      @endif
      <h2 class="pb-title mt-6 text-(--b-heading) uppercase">{{ $data['title'] }}</h2>
    </div>
    <div class="flex flex-wrap -mx-4">
      @foreach ($data['logos'] as $item)
      <div class="w-full sm:w-1/2 md:w-1/3 lg:w-1/6 px-4">
        <div class="relative h-64 w-full flex items-center justify-center">
          @include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'h-6 w-32'])
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
