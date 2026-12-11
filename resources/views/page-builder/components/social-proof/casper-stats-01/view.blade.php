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
      <div class="max-w-sm lg:max-w-none mx-auto">
        <div class="flex flex-wrap -mx-4">
          @foreach ($data['stats'] as $item)
          <div class="w-full lg:w-1/3 px-4 mb-10 pb-10 lg:mb-0 lg:pb-0 border-b lg:border-b-0 lg:border-r border-(--b-text)/20">
            <div class="flex items-center lg:justify-center">
              @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'block w-16 xl:w-20 h-16 xl:h-20', 'placeholderClass' => 'block w-16 xl:w-20 h-16 xl:h-20'])
              <div class="ml-5 xl:ml-8">
                <span class="block text-4xl xl:text-6xl font-semibold text-(--b-heading)">{{ $item['value'] }}</span>
                <span class="sm:text-lg tracking-tight text-(--b-text)">{{ $item['label'] }}</span>
              </div>
            </div>
          </div>
          @endforeach
          </div>
      </div>
      @endif
    </div>
  </div>
</div>
