<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="relative bg-no-repeat bg-center bg-cover bg-fixed overflow-hidden rounded-4xl">
      @if ($elements['background'] && ($backgroundUrl = $pb->image($data['background'])))
      <img src="{{ $backgroundUrl }}" alt="" class="absolute inset-0 size-full object-cover" aria-hidden="true">
      <div class="absolute inset-0 bg-(--b-background)/60" aria-hidden="true"></div>
      @endif
      <div class="absolute top-0 left-0 w-full z-10 p-16 py-20 text-center overflow-y-auto h-full">
        <h2 class="pb-title mb-5 text-(--b-heading)">{{ $data['title'] }}</h2>
        @if ($elements['items'] && filled($data['items']))
        @foreach ($data['items'] as $item)
        <p class="mb-36 text-(--b-heading) max-w-lg mx-auto">{{ $item['text'] }}</p>
        @endforeach
        @endif
        <div class="flex flex-wrap items-center justify-center -m-5">
          @foreach ($data['logos'] as $item)
          <div class="w-auto p-5">
            @include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'h-10 w-32'])
          </div>
          @endforeach
          </div>
      </div>
    </div>
  </div>
</div>
