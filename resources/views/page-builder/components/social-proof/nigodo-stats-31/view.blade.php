<div class="relative overflow-hidden overflow-x-clip">
  <div class="pb-container relative">
    <div class="flex flex-wrap -mx-4 items-center">
      <div class="w-full lg:w-1/2 px-4 mb-20 lg:mb-0">
        <div class="max-w-lg mb-12">
          @if ($elements['badge'] && filled($data['badge']))
          <span class="pb-eyebrow text-(--b-accent)">{{ $data['badge'] }}</span>
          @endif
          <h1 class="pb-title mt-4 mb-6 text-(--b-heading)">{{ $data['title'] }}</h1>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="pb-lead">{{ $data['subtitle'] }}</p>
          @endif
        </div>
        @if ($elements['stats'] && filled($data['stats']))
        <div class="flex flex-wrap -mx-4">
          @foreach ($data['stats'] as $item)
          <div class="w-full md:w-1/2 px-4 mb-20 text-center">
            <h3 class="pb-stat mb-3 text-(--b-heading)">{{ $item['value'] }}</h3>
            <h4 class="text-(--b-heading)">{{ $item['label'] }}</h4>
          </div>
          @endforeach
          </div>
        @endif
      </div>
      @if ($elements['image'])
      <div class="w-full lg:w-1/2 px-4">
        @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'block w-full h-full border-3 border-(--b-accent) shadow-md pb-media'])
      </div>
      @endif
    </div>
  </div>
</div>
