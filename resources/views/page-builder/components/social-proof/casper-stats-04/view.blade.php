<div class="relative overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-wrap items-center -mx-4">
      <div class="relative z-10 w-full lg:w-1/2 px-4 mb-20 lg:mb-0">
        <div class="max-w-md lg:max-w-xl mx-auto">
          <h2 class="pb-title text-(--b-heading) mb-3">{{ $data['title'] }}</h2>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="pb-lead max-w-md text-(--b-text) mb-24">{{ $data['subtitle'] }}</p>
          @endif
          @if ($elements['stats'] && filled($data['stats']))
          <div class="flex flex-wrap">
            @foreach ($data['stats'] as $item)
            <div class="w-full lg:w-1/2 px-4 mb-10 pb-10 lg:mb-0 lg:pb-0 border-b lg:border-b-0 lg:border-r border-(--b-text)/20">
              <div class="flex items-center lg:justify-center">
                @include('page-builder.partials.image', ['image' => $item['image'], 'role' => 'photo', 'frame' => 'block w-16 h-16'])
                <div class="ml-6">
                  <span class="pb-stat block text-(--b-heading)">{{ $item['value'] }}</span>
                  <span class="text-(--b-text)">{{ $item['label'] }}</span>
                </div>
              </div>
            </div>
            @endforeach
            </div>
          @endif
        </div>
      </div>
      @if ($elements['image'])
      <div class="relative w-full lg:w-1/2 px-4">
        @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'relative block w-full max-w-md xl:max-w-lg mx-auto lg:mr-0 aspect-[4/3] max-h-[40rem]'])
      </div>
      @endif
    </div>
  </div>
</div>
