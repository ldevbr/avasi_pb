<div class="relative overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="max-w-3xl mx-auto mb-12 lg:mb-20 text-center">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="text-xs text-(--b-accent) font-semibold">{{ $data['badge'] }}</span>
      @endif
      <h2 class="mt-8 mb-10 text-4xl font-semibold font-heading text-(--b-heading)">{{ $data['title'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="mb-16 text-xl text-(--b-text)">{{ $data['subtitle'] }}</p>
      @endif
    </div>
    @foreach ($data['plans'] as $item)
    <div class="mb-6 py-6 px-6 lg:pl-12 lg:pr-6 bg-(--b-surface) rounded-xl">
      <div class="flex flex-wrap -mx-4">
        <div class="w-full lg:w-2/3 px-4 mb-4 lg:mb-0">
          <div class="max-w-xl lg:pt-6">
            <div class="max-w-md mb-10">
              <h2 class="text-3xl md:text-4xl font-semibold font-heading text-(--b-heading)">{{ $item['name'] }}</h2>
            </div>
            <p class="mb-10 text-xl text-(--b-text)">{{ $item['text'] }}</p>
            <ul class="flex flex-wrap text-left text-base lg:text-lg">
              @foreach ($pb->lines($item['features']) as $line)
              <li class="w-full lg:w-1/2 mb-6 flex items-center">
                <svg class="mr-2" width="20" height="20" viewbox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path fill-rule="evenodd" clip-rule="evenodd" d="M5.67 0H14.34C17.73 0 20 2.38 20 5.92V14.091C20 17.62 17.73 20 14.34 20H5.67C2.28 20 0 17.62 0 14.091V5.92C0 2.38 2.28 0 5.67 0ZM9.43 12.99L14.18 8.24C14.52 7.9 14.52 7.35 14.18 7C13.84 6.66 13.28 6.66 12.94 7L8.81 11.13L7.06 9.38C6.72 9.04 6.16 9.04 5.82 9.38C5.48 9.72 5.48 10.27 5.82 10.62L8.2 12.99C8.37 13.16 8.59 13.24 8.81 13.24C9.04 13.24 9.26 13.16 9.43 12.99Z" fill="currentColor"></path>
                </svg>
                <p class="font-medium">{{ $line }}</p>
              </li>
              @endforeach
              </ul>
          </div>
        </div>
        <div class="w-full lg:w-1/3 px-4">
          <div class="bg-(--b-background) p-12 h-full rounded-xl text-center">
            <span class="inline-block mb-4 px-3 py-1 bg-(--b-accent)/10 rounded-sm">
              <h3 class="text-xs font-semibold text-(--b-accent)">{{ $item['extra_text'] }}</h3>
            </span>
            <p class="mb-6 lg:mb-12 text-(--b-text)">{{ $item['extra_text_2'] }}</p>
            <div class="flex justify-center mb-12">
              <span class="self-start inline-block mr-1 text-xl font-semibold text-(--b-text)">{{ $item['extra_text_3'] }}</span>
              <p class="self-end text-5xl font-semibold font-heading">{{ $item['price'] }}</p>
            </div>
            @include('page-builder.partials.button', ['button' => $item['button'], 'class' => 'pb-btn block mb-4 py-4 text-sm text-center font-medium leading-normal'])
            <p class="text-(--b-text)">{{ $item['extra_text_4'] }}</p>
          </div>
        </div>
      </div>
    </div>
    @endforeach
    </div>
</div>
