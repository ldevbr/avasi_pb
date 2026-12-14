<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="mb-20 max-w-2xl mx-auto text-center">
      <h2 class="pb-title text-(--b-heading)">{{ $data['title'] }}</h2>
    </div>
    <div class="pb-container">
      <div class="flex flex-wrap -m-3">
        <div class="w-full md:w-7/12 p-3">
          <div class="group relative p-8 pb-36 h-full overflow-hidden rounded-lg">
            <div class="relative z-10">
              @if ($elements['subtitle'] && filled($data['subtitle']))
              <h3 class="pb-lead mb-20 text-(--b-heading) max-w-xs">{{ $data['subtitle'] }}</h3>
              @endif
              @if ($elements['image'])
              @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'relative right-28 ml-auto transform group-hover:scale-110 transition duration-500 w-full aspect-[4/3] max-h-[40rem]'])
              @endif
            </div>
            @if ($elements['background'] && ($backgroundUrl = $pb->image($data['background'])))
            <img src="{{ $backgroundUrl }}" alt="" class="absolute top-0 left-0 w-full h-full object-cover" aria-hidden="true">
            <div class="absolute inset-0 bg-(--b-background)/70" aria-hidden="true"></div>
            @endif
          </div>
        </div>
        <div class="w-full md:w-5/12 p-3">
          <div class="pb-card relative flex flex-col justify-between p-8 pb-0 h-full bg-(--b-heading) overflow-hidden text-(--b-background)">
            <div class="mb-10 max-w-xs">
              @if ($elements['extra_text'] && filled($data['extra_text']))
              <h3 class="mb-4 text-(--b-background)">{{ $data['extra_text'] }}</h3>
              @endif
              @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
              <p class="text-(--b-background)">{{ $data['extra_text_2'] }}</p>
              @endif
            </div>
            @if ($elements['image_2'])
            <div class="block">
              @include('page-builder.partials.image', ['image' => $data['image_2'], 'role' => 'photo', 'frame' => 'mx-auto transform hover:scale-105 transition duration-500 w-full aspect-[4/3] max-h-[40rem]'])
            </div>
            @endif
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
