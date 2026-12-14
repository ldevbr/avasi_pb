<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-wrap lg:items-center -m-8">
      @if ($elements['image'])
      <div class="w-full md:w-1/2 p-8">
        <div class="mx-auto">
          @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'transform hover:-translate-y-2 transition duration-500 w-full aspect-[4/3] max-h-[40rem]'])
        </div>
      </div>
      @endif
      <div class="w-full md:w-1/2 p-8">
        <div class="md:max-w-md">
          <h2 class="pb-title mb-4 text-(--b-heading)">{{ $data['title'] }}</h2>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="pb-lead mb-20">{{ $data['subtitle'] }}</p>
          @endif
          <div class="flex flex-wrap">
            @foreach ($data['benefits'] as $item)
            <div class="w-full">
              <div class="cursor-pointer block py-4 border-t border-b">
                <div class="flex flex-wrap justify-between items-center mb-0 -m-2">
                  <div class="w-auto p-2">
                    <h3 class="pb-heading text-(--b-heading)">{{ $item['title'] }}</h3>
                  </div>
                  <div class="w-auto p-2">
                    <span class="inline-block transform">
                        <svg width="16" height="16" viewbox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                          <path d="M3.33268 10L7.99935 5.33333L12.666 10" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                        </svg>
                    </span>
                  </div>
                </div>
                <div class="flex flex-wrap">
                    <div class="duration-500">
                        <p class="">{{ $item['text'] }}</p>
                    </div>
                </div>
              </div>
            </div>
            @endforeach
            </div>
        </div>
      </div>
    </div>
  </div>
</div>
