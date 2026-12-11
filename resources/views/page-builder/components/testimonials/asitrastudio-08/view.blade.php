<div class="relative overflow-hidden overflow-x-clip">
  <div class="container mx-auto px-4">
    <h1 class="font-heading text-6xl md:text-9xl tracking-tighter mb-20 text-(--b-heading)">{{ $data['title'] }}</h1>
    <div>
        <div class="overflow-hidden">
            <div class="whitespace-nowrap flex overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
                @foreach ($data['testimonials'] as $item)
                <div class="inline-block w-full whitespace-normal mx-2 snap-start shrink-0">
                    <p class="max-w-5xl mb-10 text-2xl sm:text-3xl leading-snug">{{ $item['quote'] }}</p>
                </div>
                @endforeach
                </div>
        </div>
      <div class="sm:flex items-center justify-between">
        <div class="flex mb-10 sm:mb-0 items-center">
          @if ($elements['image'])
          @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'mr-4 w-full', 'placeholderClass' => 'mr-4 w-full aspect-[4/3]'])
          @endif
          <div>
            @if ($elements['subtitle'] && filled($data['subtitle']))
            <span class="block">{{ $data['subtitle'] }}</span>
            @endif
            @if ($elements['extra_text'] && filled($data['extra_text']))
            <span class="block text-sm text-(--b-text)">{{ $data['extra_text'] }}</span>
            @endif
          </div>
        </div>
        <div>
        </div>
      </div>
    </div>
  </div>
</div>
