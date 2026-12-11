<div class="relative overflow-hidden overflow-x-clip">
  <div class="relative container mx-auto px-4">
    <div class="relative">
      <div class="max-w-4xl mx-auto text-center mb-16">
        <h2 class="font-heading text-4xl sm:text-5xl sm:text-7xl font-medium text-(--b-heading) tracking-tight mb-3">{{ $data['title'] }}</h2>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="max-w-md mx-auto text-lg text-(--b-text)">{{ $data['subtitle'] }}</p>
        @endif
      </div>
      @if ($elements['stats'] && filled($data['stats']))
      <div class="max-w-sm lg:max-w-5xl mx-auto">
        <div class="flex flex-wrap -mx-4">
          @foreach ($data['stats'] as $item)
          <div class="w-full lg:w-1/2 px-4 mb-8 lg:mb-0">
            <div class="h-full p-8 rounded-3xl shadow-box-violet overflow-hidden bg-(--b-heading)/10">
              @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'block mb-32 w-full', 'placeholderClass' => 'block mb-32 w-full aspect-[4/3]'])
              <h3 class="text-5xl sm:text-6xl font-semibold text-(--b-background)/50">{{ $item['value'] }}</h3>
              <span class="text-xl font-medium text-(--b-background)/50 tracking-tight">{{ $item['label'] }}</span>
              <p class="max-w-xs text-sm text-(--b-background)/50">{{ $item['extra_text'] }}</p>
            </div>
          </div>
          @endforeach
          </div>
      </div>
      @endif
    </div>
  </div>
</div>
