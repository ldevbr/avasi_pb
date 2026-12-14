<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="relative h-screen bg-no-repeat bg-contain bg-center">
      @foreach ($data['logos'] as $item)
      <div class="hidden md:flex items-center justify-center absolute z-10 top-0 right-0 w-64 lg:w-80 h-64 md:h-80 transform lg:-translate-x-1/2 mr-16 bg-no-repeat bg-contain">
        @include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'h-6 lg:h-8 w-32'])
      </div>
      @endforeach
      <div class="relative flex w-full h-full items-center justify-center">
        <div class="max-w-xs px-10 lg:px-0 text-center">
          @if ($elements['badge'] && filled($data['badge']))
          <span class="pb-eyebrow text-(--b-accent)">{{ $data['badge'] }}</span>
          @endif
          <h2 class="pb-title mt-6 text-(--b-heading) uppercase">{{ $data['title'] }}</h2>
        </div>
      </div>
    </div>
    <div class="md:hidden flex flex-wrap -mx-4">
      @foreach ($data['logos_2'] as $item)
      <div class="w-full sm:w-1/2 md:w-1/3 lg:w-1/6 px-4">
        <div class="relative h-64 w-full flex items-center justify-center">
          @include('page-builder.partials.image', ['image' => $item['image'], 'role' => 'photo', 'frame' => 'h-6 w-full'])
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
