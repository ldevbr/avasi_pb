<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="pb-container">
      <div class="flex flex-wrap items-center justify-between -mx-4">
        <div class="hidden lg:block w-auto px-4">
        </div>
        <div class="w-full lg:w-2/3 px-4">
          <div class="max-w-3xl mx-auto text-center">
            @if ($elements['badge'] && filled($data['badge']))
            <span class="pb-eyebrow inline-block mb-5 text-(--b-accent)">{{ $data['badge'] }}</span>
            @endif
            <div class="overflow-hidden">
                <h2 class="pb-title mb-12 text-(--b-heading)">{{ $data['title'] }}</h2>
                    <div class="flex -m-3 overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
                    @foreach ($data['testimonials'] as $item)
                    <div class="shrink-0 w-full p-3 snap-start">
                        <h2 class="pb-heading mb-8 text-(--b-heading)">{{ $item['name'] }}</h2>
                        <p class="pb-quote max-w-lg mx-auto mb-9 text-(--b-heading)">{{ $item['quote'] }}</p>
                        <div>
                          @include('page-builder.partials.image', ['image' => $item['avatar'], 'role' => 'avatar', 'frame' => 'w-16 h-16 mb-6 mx-auto rounded-full border-2 border-(--b-text)/20 shadow-sm'])
                          <h5 class="mb-1 text-(--b-heading)">{{ $item['role'] }}</h5>
                          <span class="text-(--b-heading)">{{ $item['text'] }}</span>
                        </div>
                    </div>
                    @endforeach
                    </div>
            </div>
          </div>
        </div>
        <div class="lg:hidden w-full px-4 mt-16">
          <div class="flex items-center justify-center">
          </div>
        </div>
        <div class="hidden lg:block w-auto px-4">
        </div>
      </div>
    </div>
  </div>
</div>
