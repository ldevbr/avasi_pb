<div class="overflow-x-clip relative">
  @if ($elements['background'] && ($backgroundUrl = $pb->image($data['background'])))
  <img src="{{ $backgroundUrl }}" alt="" class="absolute inset-0 size-full object-cover" aria-hidden="true">
  <div class="absolute inset-0 bg-(--b-background)/60" aria-hidden="true"></div>
  @endif
  <div class="pb-container relative">
    <div class="pb-container max-w-2xl">
      <div class="flex flex-wrap -mx-4 mb-10 py-16 lg:py-20 px-6 lg:px-24 bg-(--b-background)">
        @if ($elements['image'])
        <div class="w-full md:w-1/6 px-4 mb-6 md:mb-0">@include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'w-full aspect-[4/3] max-h-[40rem]'])</div>
        @endif
        <div class="w-full md:w-5/6 px-4">
            <div class="overflow-hidden">
                <h2 class="pb-title mb-12 text-(--b-heading)">{{ $data['title'] }}</h2>
                    <div class="flex -m-3 overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
                    @foreach ($data['testimonials'] as $item)
                    <div class="shrink-0 w-full p-3 snap-start">
                        <h2 class="pb-quote text-(--b-heading) mb-10">{{ $item['quote'] }}</h2>
                        <h5 class="pb-heading text-(--b-heading)">{{ $item['name'] }}</h5><span class="text-(--b-text)">{{ $item['role'] }}</span>
                    </div>
                    @endforeach
                    </div>
            </div>
          <div class="flex items-center mt-6">
            <span class="inline-block p-2 border-2 border-(--b-accent) mr-6 rounded-full">
            </span>
            <span class="inline-block p-2 border-2 mr-6 rounded-full">
            </span>
            <span class="inline-block p-2 border-2 rounded-full">
            </span>
          </div>
        </div>
      </div>
      <div>
        <ul class="flex justify-center">
          <li><span class="inline-block w-2 h-2 mr-2 transform rotate-45"></span></li>
          <li><span class="inline-block w-2 h-2 mr-2 transform rotate-45"></span></li>
          <li><span class="inline-block w-2 h-2 mr-2 transform rotate-45"></span></li>
        </ul>
      </div>
    </div>
  </div>
</div>
