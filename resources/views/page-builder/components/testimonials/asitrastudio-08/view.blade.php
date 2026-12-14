<div class="relative overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <h1 class="pb-title mb-20 text-(--b-heading)">{{ $data['title'] }}</h1>
    <div>
        <div class="overflow-hidden">
            <div class="whitespace-nowrap flex overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
                @foreach ($data['testimonials'] as $item)
                <div class="inline-block w-full whitespace-normal mx-2 snap-start shrink-0">
                    <p class="pb-quote max-w-5xl mb-10">{{ $item['quote'] }}</p>
                </div>
                @endforeach
                </div>
        </div>
      <div class="sm:flex items-center justify-between">
        <div class="flex mb-10 sm:mb-0 items-center">
          @if ($elements['image'])
          @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'mr-4 w-full aspect-[4/3] max-h-[40rem]'])
          @endif
          <div>
            @if ($elements['subtitle'] && filled($data['subtitle']))
            <span class="pb-lead block">{{ $data['subtitle'] }}</span>
            @endif
            @if ($elements['extra_text'] && filled($data['extra_text']))
            <span class="text-sm block text-(--b-text)">{{ $data['extra_text'] }}</span>
            @endif
          </div>
        </div>
        <div>
        </div>
      </div>
    </div>
  </div>
</div>
