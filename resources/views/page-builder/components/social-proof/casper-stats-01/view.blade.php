<div class="relative overflow-hidden overflow-x-clip">
  <div class="pb-container relative">
    <div class="relative">
      <div class="max-w-4xl mx-auto text-center mb-16">
        <h2 class="pb-title text-(--b-heading) mb-3">{{ $data['title'] }}</h2>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="pb-lead max-w-md mx-auto text-(--b-text)">{{ $data['subtitle'] }}</p>
        @endif
      </div>
      @if ($elements['stats'] && filled($data['stats']))
      <div class="max-w-sm lg:max-w-none mx-auto">
        <div class="flex flex-wrap -mx-4">
          @foreach ($data['stats'] as $item)
          <div class="w-full lg:w-1/3 px-4 mb-10 pb-10 lg:mb-0 lg:pb-0 border-b lg:border-b-0 lg:border-r border-(--b-text)/20">
            <div class="flex items-center lg:justify-center">
              @include('page-builder.partials.image', ['image' => $item['image'], 'role' => 'photo', 'frame' => 'block w-16 xl:w-20 h-16 xl:h-20'])
              <div class="ml-5 xl:ml-8">
                <span class="pb-stat block text-(--b-heading)">{{ $item['value'] }}</span>
                <span class="text-(--b-text)">{{ $item['label'] }}</span>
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
