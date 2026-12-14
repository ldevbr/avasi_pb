<div class="relative overflow-hidden overflow-x-clip">
  <div class="pb-container relative z-10">
    <div class="text-center">
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <span class="pb-lead inline-block mb-14 xl:mb-28 text-(--b-text) uppercase">{{ $data['subtitle'] }}</span>
      @endif
      @if ($elements['items'] && filled($data['items']))
      <div class="pb-container flex flex-wrap">
        @foreach ($data['items'] as $item)
        <div class="p-4 w-1/2 sm:w-1/5">
          <div class="pb-card flex p-4 w-16 h-16 mb-5 xl:mb-11 mx-auto justify-center items-center text-center bg-(--b-background)">
            @include('page-builder.partials.image', ['image' => $item['image'], 'role' => 'photo', 'frame' => 'mx-auto w-full aspect-[4/3] max-h-[40rem]'])
          </div>
          <h3 class="text-(--b-heading)">{{ $item['text'] }}</h3>
        </div>
        @endforeach
        </div>
      @endif
    </div>
  </div>
</div>
