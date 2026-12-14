<div class="relative overflow-hidden overflow-x-clip">
  <div class="relative">
    <div class="pb-container">
      <div class="pt-16 pb-8 xl:pb-4 text-center">
        <div class="relative z-10 inline-block">
          <h1 class="pb-display relative text-(--b-heading)">{{ $data['title'] }}</h1>
        </div>
      </div>
    </div>
    <div class="flex flex-wrap">
      @if ($elements['items'] && filled($data['items']))
      @foreach ($data['items'] as $item)
      <div class="w-full md:w-1/3">
        <div class="group block bg-radial to-(--b-accent) from-(--b-heading)">
          <div class="relative h-112 md:h-148 bg-(--b-heading)/0 transition duration-500">
            <div class="absolute top-0 left-0 w-full h-full flex items-center justify-center">
              @include('page-builder.partials.image', ['image' => $item['image'], 'role' => 'photo', 'frame' => 'h-64 lg:h-96 transform group-hover:scale-105 transition duration-300 w-full'])
            </div>
            <div class="relative flex flex-col p-10 h-full">
              <span class="block text-5xl text-(--b-heading) font-medium">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
              <span class="pb-heading block mt-auto text-(--b-heading)">{{ $item['title'] }}</span>
              <span class="block text-(--b-heading)">{{ $item['text'] }}</span>
            </div>
          </div>
        </div>
      </div>
      @endforeach
      @endif
      @if ($elements['items_2'] && filled($data['items_2']))
      <div class="w-full md:w-1/3">
        @foreach ($data['items_2'] as $item)
        <div class="group block bg-radial to-(--b-accent) from-(--b-accent)">
          <div class="relative h-74 bg-(--b-accent)/0 transition duration-500">
            <div class="absolute top-0 left-0 w-full h-full flex items-center justify-center">
              @include('page-builder.partials.image', ['image' => $item['image'], 'role' => 'photo', 'frame' => 'h-52 lg:h-64 transform group-hover:scale-105 transition duration-300 w-full'])
            </div>
            <div class="relative flex flex-col p-10 h-full">
              <span class="block text-5xl text-(--b-button-text) font-medium">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
              <span class="block mt-auto text-(--b-button-text)">{{ $item['text'] }}</span>
            </div>
          </div>
        </div>
        @endforeach
        </div>
      @endif
      </div>
  </div>
</div>
