<div class="overflow-x-clip">
  <nav>
    <div class="flex px-4 md:px-14 items-center relative">
      @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
      <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-8 w-auto">
      @else
      <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
      @endif
      <div class="hidden lg:flex items-center ml-auto">
        <div class="flex items-center mr-12">
          <span class="inline-block text-(--b-background) hover:text-(--b-text) transition duration-200">
            <svg width="20" height="21" viewbox="0 0 20 21" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M18.8027 12.3008C17.6176 11.0314 16.9713 9.3516 17 7.6152V7C17 5.14348 16.2625 3.36301 14.9497 2.05025C13.637 0.737498 11.8565 0 10 0C8.14349 0 6.36301 0.737498 5.05025 2.05025C3.7375 3.36301 3 5.14348 3 7V7.6152C3.02865 9.3516 2.38239 11.0314 1.1973 12.3008C0.505081 13.0397 0.083117 13.9909 0 15C0.000873479 15.7954 0.317225 16.5579 0.879645 17.1204C1.44206 17.6828 2.20462 17.9991 3 18H5.142C5.36235 18.8565 5.86067 19.6157 6.55884 20.1586C7.25701 20.7015 8.11559 20.9975 9 21H11C11.8844 20.9975 12.743 20.7015 13.4412 20.1586C14.1393 19.6157 14.6376 18.8565 14.858 18H17C17.3988 17.9978 17.7932 17.9165 18.1603 17.7609C18.5275 17.6052 18.8601 17.3782 19.1389 17.0931C19.4177 16.808 19.6373 16.4705 19.7847 16.0999C19.9322 15.7294 20.0047 15.3333 19.998 14.9346C19.9007 13.9489 19.4805 13.023 18.8027 12.3008ZM11 19H9C8.65056 18.9988 8.30756 18.9058 8.00539 18.7303C7.70322 18.5548 7.45248 18.3029 7.2783 18H12.7217C12.5475 18.3029 12.2968 18.5548 11.9946 18.7303C11.6924 18.9058 11.3494 18.9988 11 19ZM17 16H3C2.74633 16.0032 2.50108 15.9091 2.31458 15.7371C2.12808 15.5651 2.01448 15.3283 1.9971 15.0752C2.06452 14.557 2.2891 14.0719 2.6406 13.6852C4.18403 12.0441 5.02994 9.86785 5 7.6152V7C5 5.67392 5.52678 4.40215 6.46447 3.46447C7.40215 2.52678 8.67392 2 10 2C11.3261 2 12.5979 2.52678 13.5355 3.46447C14.4732 4.40215 15 5.67392 15 7V7.6152C14.9701 9.86785 15.816 12.0441 17.3594 13.6852C17.6938 14.055 17.916 14.5124 18 15.0039C17.9987 15.2683 17.8927 15.5215 17.7054 15.7081C17.518 15.8948 17.2644 15.9997 17 16Z" fill="currentColor"></path>
            </svg>
          </span>
          <div class="w-px h-12 mx-6 bg-(--b-surface)"></div>
          <span class="inline-flex items-center">
            <div class="relative w-10 h-10 rounded-full mr-4">
              @if ($elements['image'])
              @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'w-full', 'placeholderClass' => 'w-full aspect-[4/3]'])
              @endif
              @if ($elements['subtitle'] && filled($data['subtitle']))
              <div class="absolute bottom-0 right-0 -mr-px -mb-1 flex w-4 h-4 items-center justify-center rounded-full bg-(--b-accent) text-(--b-button-text) text-xs font-bold">{{ $data['subtitle'] }}</div>
              @endif
            </div>
            @if ($elements['extra_text'] && filled($data['extra_text']))
            <span class="font-medium">{{ $data['extra_text'] }}</span>
            @endif
          </span>
        </div>
        @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary relative group inline-flex h-12 w-24 items-center justify-center border overflow-hidden'])
      </div>
    </div>
  </nav>
</div>
