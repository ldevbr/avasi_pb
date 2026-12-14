<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="mb-12 md:mb-28 max-w-3xl">
      <h1 class="pb-title relative max-w-xl xl:max-w-3xl text-(--b-heading)">{{ $data['title'] }}</h1>
    </div>
    <div class="flex flex-wrap -m-3 mb-16">
      <div class="w-full md:w-1/2 p-3">
        <div class="relative overflow-hidden">
          @if ($elements['image'])
          @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'w-full pb-media aspect-[4/3] max-h-[40rem]'])
          @endif
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="pb-lead absolute bottom-0 left-0 px-14 pb-16 text-(--b-heading)">{{ $data['subtitle'] }}</p>
          @endif
        </div>
      </div>
      @if ($elements['image_2'])
      <div class="w-full md:w-1/2 p-3">
        <div class="relative overflow-hidden">
          @include('page-builder.partials.image', ['image' => $data['image_2'], 'role' => 'photo', 'frame' => 'w-full pb-media aspect-[4/3] max-h-[40rem]'])
        </div>
      </div>
      @endif
    </div>
    <div class="flex flex-wrap justify-center">
      <div class="w-auto">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary'])</div>
    </div>
  </div>
</div>
