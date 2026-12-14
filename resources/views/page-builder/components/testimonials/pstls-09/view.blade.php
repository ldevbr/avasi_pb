<div class="overflow-hidden relative overflow-x-clip">
    @if ($elements['background'] && ($backgroundUrl = $pb->image($data['background'])))
    <img src="{{ $backgroundUrl }}" alt="" class="absolute top-0 left-0 w-full h-full object-cover" aria-hidden="true">
    <div class="absolute inset-0 bg-(--b-background)/60" aria-hidden="true"></div>
    @endif
  <div class="pb-container relative">
    <div class="flex flex-wrap -mx-4 items-center">
      <div class="w-full md:w-1/2 lg:w-2/5 px-4 mb-20 lg:mb-0">
        <div class="max-w-md">
          @if ($elements['image'])
          @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'block mb-6 w-full aspect-[4/3] max-h-[40rem]'])
          @endif
            <div class="overflow-hidden">
                <h2 class="pb-title mb-12 text-(--b-heading)">{{ $data['title'] }}</h2>
                    <div class="flex -m-3 overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
                    @foreach ($data['testimonials'] as $item)
                    <div class="shrink-0 w-full p-3 snap-start">
                        <h2 class="pb-quote mb-12 text-(--b-heading)">{{ $item['quote'] }}</h2>
                        <h5 class="pb-heading mb-2 text-(--b-heading)">{{ $item['name'] }}</h5><span class="text-(--b-text)">{{ $item['role'] }}</span>
                    </div>
                    @endforeach
                    </div>
            </div>
        </div>
      </div>
      <div class="w-full md:w-1/2 lg:w-3/5 xl:w-7/12 px-4">
        <div class="relative pt-12 max-w-lg">
          @if ($elements['image_2'])
          @include('page-builder.partials.image', ['image' => $data['image_2'], 'role' => 'photo', 'frame' => 'relative w-full aspect-[4/3] max-h-[40rem]'])
          @endif
          <div class="relative flex justify-around xl:justify-start">
            <div class="xl:ml-4 mt-4">
              <ul class="flex">
                <li class="mr-2"><span class="block w-2 h-2 bg-(--b-accent)/10 transform rotate-45"></span></li>
                    <li class="mr-2"><span class="block w-2 h-2 bg-(--b-heading) transform rotate-45 text-(--b-background)"></span></li>
                    <li class="mr-2"><span class="block w-2 h-2 bg-(--b-heading) transform rotate-45 text-(--b-background)"></span></li>
                    <li><span class="block w-2 h-2 bg-(--b-heading) transform rotate-45 text-(--b-background)"></span></li>
              </ul>
            </div>
            <div class="xl:ml-44 inline-flex">
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
