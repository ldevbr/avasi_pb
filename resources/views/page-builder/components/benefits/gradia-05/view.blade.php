<div class="relative overflow-hidden overflow-x-clip">
  <div class="relative z-10 container mx-auto px-4">
    <div class="md:max-w-3xl md:mx-auto">
      <h2 class="mb-20 max-w-xl font-heading font-bold text-6xl sm:text-7xl text-(--b-heading)">{{ $data['title'] }}</h2>
      <div class="flex flex-wrap -m-5">
        <div class="w-full md:w-1/2 md:relative md:top-12 p-5">
          <div class="h-full p-9 transform hover:-translate-y-3 bg-gradient-orange2 rounded-2xl transition ease-out duration-1000">
            @if ($elements['subtitle'] && filled($data['subtitle']))
            <p class="mb-4 font-heading text-base text-(--b-heading)/70">{{ $data['subtitle'] }}</p>
            @endif
            @if ($elements['extra_text'] && filled($data['extra_text']))
            <h3 class="mb-20 font-heading font-bold text-(--b-heading) text-3xl">{{ $data['extra_text'] }}</h3>
            @endif
            @if ($elements['stats'] && filled($data['stats']))
            <div>
              @foreach ($data['stats'] as $item)
              <div class="pr-7">
                <div class="relative z-10 p-5 text-center bg-(--b-heading) rounded-10 shadow-2xl text-(--b-background)">
                  <p class="mb-3 text-3xl font-bold text-(--b-background)">{{ $item['value'] }}</p>
                  <p class="mb-3 text-xs font-bold text-(--b-background)">{{ $item['label'] }}</p>
                  <p class="text-xs text-(--b-background)">{{ $item['extra_text'] }}</p>
                </div>
              </div>
              @endforeach
              </div>
            @endif
          </div>
        </div>
        <div class="w-full md:w-1/2 p-5">
          <div class="flex flex-col justify-between h-full transform hover:-translate-y-3 overflow-hidden bg-gradient-blue rounded-2xl transition ease-out duration-1000">
            <div class="p-9 pb-0">
              @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
              <p class="mb-4 font-heading text-base text-(--b-heading)/70">{{ $data['extra_text_2'] }}</p>
              @endif
              @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
              <h3 class="mb-5 font-heading font-bold text-(--b-heading) text-3xl">{{ $data['extra_text_3'] }}</h3>
              @endif
            </div>
            @if ($elements['image'])
            @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'mx-auto w-full', 'placeholderClass' => 'mx-auto w-full aspect-[4/3]'])
            @endif
          </div>
        </div>
        @foreach ($data['benefits'] as $item)
        <div class="w-full md:w-1/2 md:relative md:top-12 p-5">
          <div class="h-full p-9 transform hover:-translate-y-3 bg-gradient-purple rounded-2xl transition ease-out duration-1000">
            <p class="mb-4 font-heading text-base text-(--b-heading)/70">{{ $item['title'] }}</p>
            <h3 class="mb-20 font-heading font-bold text-(--b-heading) text-3xl">{{ $item['text'] }}</h3>@include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'mx-auto w-full', 'placeholderClass' => 'mx-auto w-full aspect-[4/3]'])
          </div>
        </div>
        @endforeach
        </div>
    </div>
  </div>
</div>
