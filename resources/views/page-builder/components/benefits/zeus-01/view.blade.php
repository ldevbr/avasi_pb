<div class="relative overflow-x-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="relative flex flex-wrap items-center -mx-4">
      <div class="relative w-full lg:w-1/2 px-4 pb-12 lg:pb-0">
        <div class="max-w-md">
          <h2 class="mb-6 lg:mb-10 text-4xl font-semibold font-heading text-(--b-heading)">{{ $data['title'] }}</h2>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="mb-6 lg:mb-10 text-xl text-(--b-text)">{{ $data['subtitle'] }}</p>
          @endif
          <div class="mb-10 border rounded-lg">
            @foreach ($data['benefits'] as $item)
            <div class="flex p-4 border-b">
              <svg class="mr-4 mt-1" width="20" height="20" viewbox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path fill-rule="evenodd" clip-rule="evenodd" d="M5.67 0H14.34C17.73 0 20 2.38 20 5.92V14.091C20 17.62 17.73 20 14.34 20H5.67C2.28 20 0 17.62 0 14.091V5.92C0 2.38 2.28 0 5.67 0ZM9.43 12.99L14.18 8.24C14.52 7.9 14.52 7.35 14.18 7C13.84 6.66 13.28 6.66 12.94 7L8.81 11.13L7.06 9.38C6.72 9.04 6.16 9.04 5.82 9.38C5.48 9.72 5.48 10.27 5.82 10.62L8.2 12.99C8.37 13.16 8.59 13.24 8.81 13.24C9.04 13.24 9.26 13.16 9.43 12.99Z" fill="currentColor"></path>
              </svg>
              <h3 class="font-semibold font-heading text-(--b-heading)">{{ $item['title'] }}</h3>
            </div>
            @endforeach
            </div>
          @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-block px-10 py-4 text-sm font-medium leading-normal'])
        </div>
      </div>
      @if ($elements['image'])
      <div class="w-full lg:w-1/2 px-4">
        @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'w-full h-112 mx-auto mb-6 md:mb-0 rounded-xl object-cover', 'placeholderClass' => 'w-full h-112 mx-auto mb-6 md:mb-0 rounded-xl object-cover'])
      </div>
      @endif
    </div>
  </div>
</div>
