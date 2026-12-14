<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="pb-card px-8 border border-(--b-text)/20">
      <div class="pb-container">
        <div class="max-w-lg mb-16 mx-auto text-center">
          @if ($elements['badge'] && filled($data['badge']))
          <span class="pb-eyebrow inline-block mb-2 text-(--b-accent)">{{ $data['badge'] }}</span>
          @endif
          <h2 class="pb-title text-(--b-heading)">{{ $data['title'] }}</h2>
        </div>
        <div class="flex flex-wrap -m-8">
          @if ($elements['image'])
          <div class="w-full md:w-1/2 p-8">
            @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'mx-auto md:ml-0 pb-media w-full aspect-[4/3] max-h-[40rem]'])
          </div>
          @endif
          <div class="w-full md:w-1/2 p-8">
            <div class="flex flex-col justify-between h-full">
              <div class="mb-20">
                <div class="overflow-hidden">
                  <div class="mb-8 whitespace-nowrap flex overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
                      @foreach ($data['testimonials'] as $item)
                      <div class="inline-block w-full whitespace-normal snap-start shrink-0">
                        <p class="pb-quote mb-10">{{ $item['quote'] }}</p>
                        <h3 class="pb-heading text-(--b-heading)">{{ $item['name'] }}</h3>
                        <p class="text-sm text-(--b-text)">{{ $item['role'] }}</p>
                      </div>
                      @endforeach
                      </div>
                </div>
              </div>
              <div class="block">
                <div class="flex flex-wrap items-center justify-between -m-4">
                  @if ($elements['images'] && filled($data['images']))
                  <div class="w-auto p-4">
                    <div class="flex flex-wrap -m-1.5">
                      @foreach ($data['images'] as $item)
                      <div class="w-auto p-1.5">
                        <span class="flex items-center justify-center w-10 h-10 bg-(--b-background) rounded-full">
                          @include('page-builder.partials.image', ['image' => $item['image'], 'role' => 'photo', 'frame' => 'w-full aspect-[4/3] max-h-[40rem]'])
                        </span>
                      </div>
                      @endforeach
                      </div>
                  </div>
                  @endif
                  <div class="w-auto p-4">
                    <div class="flex flex-wrap -m-2">
                      <div class="w-auto p-2">
                      </div>
                      <div class="w-auto p-2">
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
