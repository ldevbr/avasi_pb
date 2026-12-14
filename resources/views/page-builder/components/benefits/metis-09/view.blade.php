<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="max-w-lg mx-auto mb-8 text-center">
        <div class="overflow-hidden">
            <h2 class="pb-title mb-12 text-(--b-heading)">{{ $data['title'] }}</h2>
                <div class="flex -m-10 overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
                @foreach ($data['benefits'] as $item)
                <div class="shrink-0 w-full p-10 snap-start">
                    <span class="pb-heading pb-card inline-block py-1 px-3 text-(--b-accent) bg-(--b-accent)/10">{{ $item['title'] }}</span>
                    <h2 class="my-3 text-(--b-heading)">{{ $item['text'] }}</h2>
                    <p class="text-(--b-text)">{{ $item['extra_text'] }}</p>
                </div>
                @endforeach
                </div>
        </div>
    </div>
    <div class="text-center mb-12">
    </div>
    @if ($elements['image'])
    <div class="pb-container relative">
      <div class="absolute">
        @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'w-full h-full'])
      </div>
    </div>
    @endif
  </div>
</div>
