<div class="overflow-hidden overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="px-8 border border-(--b-text)/20 rounded-3xl">
      <div class="max-w-7xl mx-auto">
        <div class="max-w-lg mb-16 mx-auto text-center">
          @if ($elements['badge'] && filled($data['badge']))
          <span class="inline-block mb-2 text-sm text-(--b-accent) font-bold uppercase tracking-widest">{{ $data['badge'] }}</span>
          @endif
          <h2 class="font-heading text-4xl md:text-5xl text-(--b-heading) font-black tracking-tight">{{ $data['title'] }}</h2>
        </div>
        <div class="flex flex-wrap -m-8">
          @if ($elements['image'])
          <div class="w-full md:w-1/2 p-8">
            @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'mx-auto md:ml-0 rounded-3xl w-full', 'placeholderClass' => 'mx-auto md:ml-0 rounded-3xl w-full aspect-[4/3]'])
          </div>
          @endif
          <div class="w-full md:w-1/2 p-8">
            <div class="flex flex-col justify-between h-full">
              <div class="mb-20">
                <div class="overflow-hidden">
                  <div class="mb-8 whitespace-nowrap flex overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
                      @foreach ($data['testimonials'] as $item)
                      <div class="inline-block w-full whitespace-normal snap-start shrink-0">
                        <p class="mb-10 text-2xl font-bold">{{ $item['quote'] }}</p>
                        <h3 class="font-heading text-2xl font-black text-(--b-heading)">{{ $item['name'] }}</h3>
                        <p class="text-sm text-(--b-text) font-bold">{{ $item['role'] }}</p>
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
                          @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'w-full', 'placeholderClass' => 'w-full aspect-[4/3]'])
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
