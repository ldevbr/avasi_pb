<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap items-center -mx-3">
      <div class="w-full lg:w-1/3 px-3 mb-10 lg:mb-0">
        @if ($elements['badge'] && filled($data['badge']))
        <span class="text-xs text-(--b-accent) font-semibold">{{ $data['badge'] }}</span>
        @endif
        <h2 class="mt-8 mb-10 text-4xl font-semibold font-heading text-(--b-heading)">{{ $data['title'] }}</h2>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="text-xl text-(--b-text)">{{ $data['subtitle'] }}</p>
        @endif
      </div>
      <div class="w-full md:w-1/2 lg:w-1/3 px-3">
        <div class="pt-12 pb-8 px-8 bg-(--b-accent) rounded-xl lg:text-center">
          @if ($elements['extra_text'] && filled($data['extra_text']))
          <h3 class="mb-6 font-semibold text-(--b-button-text)">{{ $data['extra_text'] }}</h3>
          @endif
          <div class="flex lg:justify-center mb-8">
            @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
            <span class="self-start inline-block mr-1 text-xl font-semibold text-(--b-button-text)">{{ $data['extra_text_2'] }}</span>
            @endif
            @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
            <p class="self-end text-5xl font-semibold text-(--b-button-text) font-heading">{{ $data['extra_text_3'] }}</p>
            @endif
          </div>
          @if ($elements['items'] && filled($data['items']))
          <ul class="mb-6 text-left">
            @foreach ($data['items'] as $item)
            <li class="flex items-center py-4 border-b border-(--b-button-text)/20">
              <svg class="mr-2" width="20" height="20" viewbox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path fill-rule="evenodd" clip-rule="evenodd" d="M5.67 0H14.34C17.73 0 20 2.38 20 5.92V14.091C20 17.62 17.73 20 14.34 20H5.67C2.28 20 0 17.62 0 14.091V5.92C0 2.38 2.28 0 5.67 0ZM9.43 12.99L14.18 8.24C14.52 7.9 14.52 7.35 14.18 7C13.84 6.66 13.28 6.66 12.94 7L8.81 11.13L7.06 9.38C6.72 9.04 6.16 9.04 5.82 9.38C5.48 9.72 5.48 10.27 5.82 10.62L8.2 12.99C8.37 13.16 8.59 13.24 8.81 13.24C9.04 13.24 9.26 13.16 9.43 12.99Z" fill="currentColor"></path>
              </svg>
              <p class="font-medium text-(--b-button-text)">{{ $item['text'] }}</p>
            </li>
            @endforeach
            </ul>
          @endif
          @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn block py-4 text-sm text-center font-medium leading-normal'])
        </div>
      </div>
      <div class="w-full md:w-1/2 lg:w-1/3 px-3">
        <div class="pt-12 pb-8 px-8 bg-(--b-background) border rounded-xl lg:text-center">
          @if ($elements['note'] && filled($data['note']))
          <h3 class="mb-6 font-semibold text-(--b-text)">{{ $data['note'] }}</h3>
          @endif
          <div class="flex lg:justify-center mb-8">
            @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
            <span class="self-start inline-block mr-1 text-xl font-semibold text-(--b-text)">{{ $data['extra_text_4'] }}</span>
            @endif
            @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
            <p class="self-end text-5xl font-semibold font-heading">{{ $data['extra_text_5'] }}</p>
            @endif
          </div>
          @if ($elements['items_2'] && filled($data['items_2']))
          <ul class="mb-6 text-left">
            @foreach ($data['items_2'] as $item)
            <li class="flex items-center py-4 border-b">
              <svg class="mr-2" width="20" height="20" viewbox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path fill-rule="evenodd" clip-rule="evenodd" d="M5.67 0H14.34C17.73 0 20 2.38 20 5.92V14.091C20 17.62 17.73 20 14.34 20H5.67C2.28 20 0 17.62 0 14.091V5.92C0 2.38 2.28 0 5.67 0ZM9.43 12.99L14.18 8.24C14.52 7.9 14.52 7.35 14.18 7C13.84 6.66 13.28 6.66 12.94 7L8.81 11.13L7.06 9.38C6.72 9.04 6.16 9.04 5.82 9.38C5.48 9.72 5.48 10.27 5.82 10.62L8.2 12.99C8.37 13.16 8.59 13.24 8.81 13.24C9.04 13.24 9.26 13.16 9.43 12.99Z" fill="currentColor"></path>
              </svg>
              <p class="font-medium">{{ $item['text'] }}</p>
            </li>
            @endforeach
            </ul>
          @endif
          @if ($elements['secondary_button'])
          @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn block py-4 text-sm text-center font-medium leading-normal'])
          @endif
        </div>
      </div>
    </div>
  </div>
</div>
