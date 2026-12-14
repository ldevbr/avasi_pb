<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container relative mb-20">
    <div class="relative z-10 flex flex-wrap justify-center items-center">
      <div class="shrink-0 order-first inline-flex items-center justify-center h-40 lg:h-52 w-40 lg:w-52">
      </div>
      <div class="w-full lg:max-w-xl text-center mx-auto">
        <div class="overflow-hidden">
            <h2 class="pb-title mb-12 text-(--b-heading)">{{ $data['title'] }}</h2>
                <div class="flex -m-3 overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
                @foreach ($data['testimonials'] as $item)
                <div class="shrink-0 w-full p-3 snap-start">
                    @include('page-builder.partials.image', ['image' => $item['avatar'], 'role' => 'avatar', 'frame' => 'w-40 h-40 mx-auto mb-10'])
                    <h2 class="pb-heading mb-8 text-(--b-heading) uppercase">{{ $item['name'] }}</h2>
                    <p class="pb-quote mb-10 text-(--b-text)">{{ $item['quote'] }}</p>
                    <h3 class="text-(--b-heading) mb-1">{{ $item['role'] }}</h3>
                    <p class="text-sm text-(--b-text) uppercase">{{ $item['text'] }}</p>
                </div>
                @endforeach
                </div>
        </div>
      </div>
      <div class="shrink-0 order-first lg:order-last inline-flex items-center justify-center h-40 lg:h-52 w-40 lg:w-52">
      </div>
    </div>
  </div>
</div>
