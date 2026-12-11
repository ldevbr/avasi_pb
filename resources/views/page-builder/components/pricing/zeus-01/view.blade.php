<div class="relative overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="max-w-2xl mx-auto mb-20 text-center">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="text-xs text-(--b-accent) font-semibold">{{ $data['badge'] }}</span>
      @endif
      <h2 class="mt-8 mb-10 text-4xl font-semibold font-heading text-(--b-heading)">{{ $data['title'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="mb-16 text-xl text-(--b-text)">{{ $data['subtitle'] }}</p>
      @endif
      <div class="max-w-max mx-auto p-1 bg-(--b-surface) rounded-sm">
        @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary px-10 py-4 text-sm font-semibold leading-normal'])
        @if ($elements['secondary_button'])
        @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'px-10 py-4 text-sm font-semibold leading-normal text-(--b-text) hover:text-(--b-heading)'])
        @endif
      </div>
    </div>
    <div class="flex flex-wrap items-center -mx-3">
      @foreach ($data['plans'] as $item)
      <div class="w-full lg:w-1/3 px-3 mb-6 lg:mb-0">
        <div class="pt-12 pb-8 px-8 border rounded-xl lg:text-center">
          <h3 class="mb-6 font-medium text-(--b-text)">{{ $item['name'] }}</h3>
          <div class="flex lg:justify-center mb-8">
            <span class="self-start inline-block mr-1 text-xl font-semibold text-(--b-text)">{{ $item['text'] }}</span>
            <p class="self-end text-5xl font-semibold font-heading">{{ $item['price'] }}</p>
            <p class="hidden self-end text-5xl font-semibold font-heading">{{ $item['extra_text'] }}</p>
          </div>
          <ul class="mb-6 text-left">
            @foreach ($pb->lines($item['features']) as $line)
            <li class="flex items-center py-4 border-b">
              <svg class="mr-2" width="20" height="20" viewbox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path fill-rule="evenodd" clip-rule="evenodd" d="M5.67 0H14.34C17.73 0 20 2.38 20 5.92V14.091C20 17.62 17.73 20 14.34 20H5.67C2.28 20 0 17.62 0 14.091V5.92C0 2.38 2.28 0 5.67 0ZM9.43 12.99L14.18 8.24C14.52 7.9 14.52 7.35 14.18 7C13.84 6.66 13.28 6.66 12.94 7L8.81 11.13L7.06 9.38C6.72 9.04 6.16 9.04 5.82 9.38C5.48 9.72 5.48 10.27 5.82 10.62L8.2 12.99C8.37 13.16 8.59 13.24 8.81 13.24C9.04 13.24 9.26 13.16 9.43 12.99Z" fill="currentColor"></path>
              </svg>
              <p class="font-medium">{{ $line }}</p>
            </li>
            @endforeach
            </ul>
          @include('page-builder.partials.button', ['button' => $item['button'], 'class' => 'pb-btn block py-4 text-sm text-center font-medium leading-normal'])
        </div>
      </div>
      @endforeach
      <div class="w-full lg:w-1/3 px-3 mb-6 lg:mb-0">
        <div class="pt-12 pb-8 px-8 bg-(--b-accent) rounded-xl lg:text-center">
          @if ($elements['note'] && filled($data['note']))
          <h3 class="mb-6 font-medium text-(--b-button-text)">{{ $data['note'] }}</h3>
          @endif
          <div class="flex lg:justify-center mb-8">
            @if ($elements['extra_text'] && filled($data['extra_text']))
            <span class="self-start inline-block mr-1 text-xl font-semibold text-(--b-button-text)">{{ $data['extra_text'] }}</span>
            @endif
            @if ($elements['items'] && filled($data['items']))
            @foreach ($data['items'] as $item)
            <p class="self-end text-5xl font-semibold text-(--b-button-text) font-heading">{{ $item['text'] }}</p>
            @endforeach
            @endif
            </div>
          @if ($elements['items_2'] && filled($data['items_2']))
          <ul class="mb-6 text-left">
            @foreach ($data['items_2'] as $item)
            <li class="flex items-center py-4 border-b border-(--b-button-text)/20">
              <svg class="mr-2" width="20" height="20" viewbox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path fill-rule="evenodd" clip-rule="evenodd" d="M5.67 0H14.34C17.73 0 20 2.38 20 5.92V14.091C20 17.62 17.73 20 14.34 20H5.67C2.28 20 0 17.62 0 14.091V5.92C0 2.38 2.28 0 5.67 0ZM9.43 12.99L14.18 8.24C14.52 7.9 14.52 7.35 14.18 7C13.84 6.66 13.28 6.66 12.94 7L8.81 11.13L7.06 9.38C6.72 9.04 6.16 9.04 5.82 9.38C5.48 9.72 5.48 10.27 5.82 10.62L8.2 12.99C8.37 13.16 8.59 13.24 8.81 13.24C9.04 13.24 9.26 13.16 9.43 12.99Z" fill="currentColor"></path>
              </svg>
              <p class="font-medium text-(--b-button-text)">{{ $item['text'] }}</p>
            </li>
            @endforeach
            </ul>
          @endif
          @if ($elements['link'])
          @include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'pb-btn inline-block py-4 w-full text-sm text-center font-medium leading-normal'])
          @endif
        </div>
      </div>
      </div>
  </div>
</div>
