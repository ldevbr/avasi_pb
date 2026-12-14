<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="max-w-xl mx-auto lg:max-w-none">
      <h1 class="pb-title mb-20 text-(--b-heading)">{{ $data['title'] }}</h1>
      <div class="flex flex-wrap -mx-4">
        <div class="w-full lg:w-1/2 px-4 mb-12 lg:mb-0">
          <div class="max-w-xl">
            @foreach ($data['benefits'] as $item)
            <div class="group block text-left w-full py-10 px-0 border-b border-(--b-text)/20">
              <div class="flex w-full justify-between items-center">
                <h5 class="pb-heading text-(--b-heading)">{{ $item['title'] }}</h5>
                <span class="inline-block transform">
                    <span class="shrink-0 ml-4">
                        <svg width="26" height="26" viewbox="0 0 26 26" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M19.4961 10.4346L12.9483 3.88682L6.40058 10.4346" stroke="black" stroke-width="1.61806" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                            <path d="M12.9453 22.2246L12.9453 4.06996" stroke="black" stroke-width="1.61806" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                        </svg>
                    </span>
                </span>
              </div>
              <div class="duration-500">
                  <div class="max-w-lg mt-8">
                    <p>{{ $item['text'] }}</p>
                  </div>
              </div>
            </div>
            @endforeach
            </div>
        </div>
        @if ($elements['image'])
        <div class="w-full lg:w-1/2 px-4">
          @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'block mx-auto lg:mr-0 w-full aspect-[4/3] max-h-[40rem]'])
        </div>
        @endif
      </div>
    </div>
  </div>
</div>
