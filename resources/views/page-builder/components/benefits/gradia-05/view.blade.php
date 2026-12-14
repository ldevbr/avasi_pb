<div class="relative overflow-hidden overflow-x-clip">
  <div class="pb-container relative z-10">
    <div class="md:max-w-3xl md:mx-auto">
      <h2 class="pb-title mb-20 max-w-xl text-(--b-heading)">{{ $data['title'] }}</h2>
      <div class="flex flex-wrap -m-5">
        <div class="w-full md:w-1/2 md:relative md:top-12 p-5">
          <div class="h-full p-9 transform hover:-translate-y-3 rounded-2xl transition ease-out duration-1000">
            @if ($elements['subtitle'] && filled($data['subtitle']))
            <p class="pb-lead mb-4 text-(--b-heading)/70">{{ $data['subtitle'] }}</p>
            @endif
            @if ($elements['extra_text'] && filled($data['extra_text']))
            <h3 class="mb-20 text-(--b-heading)">{{ $data['extra_text'] }}</h3>
            @endif
            @if ($elements['stats'] && filled($data['stats']))
            <div>
              @foreach ($data['stats'] as $item)
              <div class="pr-7">
                <div class="pb-card relative z-10 p-5 text-center bg-(--b-heading) shadow-2xl text-(--b-background)">
                  <p class="pb-stat mb-3 text-(--b-background)">{{ $item['value'] }}</p>
                  <p class="text-sm mb-3 text-(--b-background)">{{ $item['label'] }}</p>
                  <p class="text-sm text-(--b-background)">{{ $item['extra_text'] }}</p>
                </div>
              </div>
              @endforeach
              </div>
            @endif
          </div>
        </div>
        <div class="w-full md:w-1/2 p-5">
          <div class="flex flex-col justify-between h-full transform hover:-translate-y-3 overflow-hidden rounded-2xl transition ease-out duration-1000">
            <div class="p-9 pb-0">
              @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
              <p class="mb-4 text-(--b-heading)/70">{{ $data['extra_text_2'] }}</p>
              @endif
              @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
              <h3 class="mb-5 text-(--b-heading)">{{ $data['extra_text_3'] }}</h3>
              @endif
            </div>
            @if ($elements['image'])
            @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'mx-auto w-full aspect-[4/3] max-h-[40rem]'])
            @endif
          </div>
        </div>
        @foreach ($data['benefits'] as $item)
        <div class="w-full md:w-1/2 md:relative md:top-12 p-5">
          <div class="h-full p-9 transform hover:-translate-y-3 rounded-2xl transition ease-out duration-1000">
            <p class="pb-heading mb-4 text-(--b-heading)/70">{{ $item['title'] }}</p>
            <h3 class="mb-20 text-(--b-heading)">{{ $item['text'] }}</h3>@include('page-builder.partials.image', ['image' => $item['image'], 'role' => 'photo', 'frame' => 'mx-auto w-full aspect-[4/3] max-h-[40rem]'])
          </div>
        </div>
        @endforeach
        </div>
    </div>
  </div>
</div>
