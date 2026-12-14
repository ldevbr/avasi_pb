<div class="relative overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-col lg:flex-row gap-12 justify-between">
      @if ($elements['image'])
      <div class="w-full lg:w-1/2">
        <div class="max-w-md lg:max-w-lg mx-auto">
          @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'shadow-md pb-media w-full aspect-[4/3] max-h-[40rem]'])
        </div>
      </div>
      @endif
      <div class="w-full lg:w-1/2">
        <div class="max-w-md lg:max-w-xl mx-auto">
          <div class="mb-12">
            <div class="mb-4">
              <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" viewbox="0 0 64 64" fill="none">
                <circle opacity="0.3" cx="32" cy="32" r="32" fill="currentColor"></circle><circle cx="32" cy="32" r="24" fill="currentColor"></circle>
                <path d="M22.0001 40H29.5904V35.062C29.5689 31.5903 30.5608 28.9811 32.1133 26.4582L27.6282 24C24.7818 26.3504 21.9786 30.9865 22.0001 35.0836V40ZM32.8249 40H40.4152V35.062C40.3937 31.5903 41.3856 28.9811 42.9381 26.4582L38.453 24C35.6066 26.3504 32.8034 30.9865 32.8249 35.0836V40Z" fill="currentColor"></path>
              </svg>
            </div>
            <h1 class="pb-title text-(--b-heading) mb-3">{{ $data['title'] }}</h1>
            @if ($elements['subtitle'] && filled($data['subtitle']))
            <p class="pb-lead text-(--b-text)">{{ $data['subtitle'] }}</p>
            @endif
          </div>
          <div>
            @if ($elements['extra_text'] && filled($data['extra_text']))
            <h2 class="text-(--b-heading) mb-1">{{ $data['extra_text'] }}</h2>
            @endif
            @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
            <p class="text-(--b-text)">{{ $data['extra_text_2'] }}</p>
            @endif
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
