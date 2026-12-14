<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="max-w-xl mb-20 xl:mb-24 mx-auto text-center">
      <h2 class="pb-title mb-12 text-(--b-heading)">{{ $data['title'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="pb-lead text-(--b-text)">{{ $data['subtitle'] }}</p>
      @endif
    </div>
    <div class="flex flex-wrap -mx-4">
      @foreach ($data['benefits'] as $item)
      <div class="w-full lg:w-1/3 px-4 mb-10 lg:mb-0">
        <div class="mb-6">
          @include('page-builder.partials.image', ['image' => $item['image'], 'role' => 'photo', 'frame' => 'h-60 w-full rounded-full'])
        </div>
        <div class="relative w-4/5 sm:w-1/2 lg:w-3/4">
          <div class="pb-card relative p-10 md:px-8 xl:px-20 bg-(--b-background)">
            <h3 class="pb-heading mb-2 text-(--b-heading)">{{ $item['title'] }}</h3>
            <p class="text-(--b-text)">{{ $item['text'] }}</p>
          </div>
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
