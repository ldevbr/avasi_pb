<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap items-center items-end justify-center mb-16 -mx-4">
      <div class="w-full lg:w-1/2 px-4 mb-4 lg:mb-0">
        @if ($elements['badge'] && filled($data['badge']))
        <span class="text-xs text-(--b-accent) font-semibold">{{ $data['badge'] }}</span>
        @endif
        <h2 class="mt-8 text-4xl font-semibold font-heading text-(--b-heading)">{{ $data['title'] }}</h2>
      </div>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <div class="w-full lg:w-1/2 px-4">
        <div class="lg:ml-auto max-w-md lg:mt-8">
          <p class="text-xl text-(--b-text)">{{ $data['subtitle'] }}</p>
        </div>
      </div>
      @endif
    </div>
    @foreach ($data['plans'] as $item)
    <div class="p-6 lg:p-12 mb-6 border rounded-xl">
      <div class="flex flex-wrap items-center -mx-4">
        <div class="w-full lg:w-1/5 px-4 mb-10 lg:mb-0 self-start">
          <h3 class="text-3xl font-semibold font-heading text-(--b-heading)">{{ $item['name'] }}</h3>
        </div>
        <div class="w-full md:w-1/2 lg:w-2/5 px-4 mb-10 lg:mb-0">
          <ul class="text-base lg:text-lg">
            @foreach ($pb->lines($item['features']) as $line)
            <li class="flex items-center mb-6">
              <svg class="mr-2" width="20" height="20" viewbox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path fill-rule="evenodd" clip-rule="evenodd" d="M5.67 0H14.34C17.73 0 20 2.38 20 5.92V14.091C20 17.62 17.73 20 14.34 20H5.67C2.28 20 0 17.62 0 14.091V5.92C0 2.38 2.28 0 5.67 0ZM9.43 12.99L14.18 8.24C14.52 7.9 14.52 7.35 14.18 7C13.84 6.66 13.28 6.66 12.94 7L8.81 11.13L7.06 9.38C6.72 9.04 6.16 9.04 5.82 9.38C5.48 9.72 5.48 10.27 5.82 10.62L8.2 12.99C8.37 13.16 8.59 13.24 8.81 13.24C9.04 13.24 9.26 13.16 9.43 12.99Z" fill="currentColor"></path>
              </svg>
              <p class="font-medium">{{ $line }}</p>
            </li>
            @endforeach
            </ul>
        </div>
        <div class="w-full md:w-1/2 lg:w-1/5 px-4 mb-10 lg:mb-0">
          <div class="flex justify-center mb-2">
            <span class="self-start inline-block mr-1 text-xl font-semibold text-(--b-text)">{{ $item['text'] }}</span>
            <p class="self-end text-5xl font-semibold font-heading">{{ $item['price'] }}</p>
          </div>
          <p class="text-center lg:text-right text-sm text-(--b-text)">{{ $item['period'] }}</p>
        </div>
        <div class="w-full lg:w-1/5 px-4 text-center lg:text-right">@include('page-builder.partials.button', ['button' => $item['button'], 'class' => 'pb-btn block lg:inline-block py-4 lg:px-12 text-sm text-center font-semibold'])</div>
      </div>
    </div>
    @endforeach
    </div>
</div>
