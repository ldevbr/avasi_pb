<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex items-center justify-between">
      <span class="shrink-0 hidden lg:block w-16 h-16 p-5 mr-5 rounded-full bg-(--b-surface) hover:bg-(--b-surface)">
        <svg class="text-(--b-text)" xmlns="http://www.w3.org/2000/svg" fill="none" viewbox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
        </svg>
      </span>
      <div class="overflow-hidden">
          <div class="flex -m-5 overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
              <div class="shrink-0 w-full p-5 snap-start">
                  <div class="max-w-2xl mx-auto text-center">
                    @if ($elements['badge'] && filled($data['badge']))
                    <span class="text-sm text-(--b-background) font-bold uppercase">{{ $data['badge'] }}</span>
                    @endif
                    <h2 class="mt-2 mb-6 text-4xl lg:text-5xl font-bold font-heading text-(--b-heading)">{{ $data['title'] }}</h2>
                    @foreach ($data['testimonials'] as $item)
                    <p class="mb-6 text-lg text-(--b-text) leading-loose">{{ $item['quote'] }}</p>
                    @endforeach
                    @if ($elements['image'])
                    @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'mb-2 mx-auto h-16 w-16 object-cover rounded-full', 'placeholderClass' => 'mb-2 mx-auto h-16 w-16 object-cover rounded-full'])
                    @endif
                    </div>
              </div>
              <div class="shrink-0 w-full p-5 snap-start">
                  <div class="max-w-2xl mx-auto text-center">
                    @if ($elements['subtitle'] && filled($data['subtitle']))
                    <span class="text-sm text-(--b-background) font-bold uppercase">{{ $data['subtitle'] }}</span>
                    @endif
                    @if ($elements['extra_text'] && filled($data['extra_text']))
                    <h2 class="mt-2 mb-6 text-4xl lg:text-5xl font-bold font-heading text-(--b-heading)">{{ $data['extra_text'] }}</h2>
                    @endif
                    @if ($elements['items'] && filled($data['items']))
                    @foreach ($data['items'] as $item)
                    <p class="mb-6 text-lg text-(--b-text) leading-loose">{{ $item['text'] }}</p>
                    @endforeach
                    @endif
                    @if ($elements['image_2'])
                    @include('page-builder.partials.image', ['image' => $data['image_2'], 'class' => 'mb-2 mx-auto h-16 w-16 object-cover rounded-full', 'placeholderClass' => 'mb-2 mx-auto h-16 w-16 object-cover rounded-full'])
                    @endif
                    </div>
              </div>
              <div class="shrink-0 w-full p-5 snap-start">
                  <div class="max-w-2xl mx-auto text-center">
                    @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
                    <span class="text-sm text-(--b-background) font-bold uppercase">{{ $data['extra_text_2'] }}</span>
                    @endif
                    @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
                    <h2 class="mt-2 mb-6 text-4xl lg:text-5xl font-bold font-heading text-(--b-heading)">{{ $data['extra_text_3'] }}</h2>
                    @endif
                    @if ($elements['items_2'] && filled($data['items_2']))
                    @foreach ($data['items_2'] as $item)
                    <p class="mb-6 text-lg text-(--b-text) leading-loose">{{ $item['text'] }}</p>
                    @endforeach
                    @endif
                    @if ($elements['image_3'])
                    @include('page-builder.partials.image', ['image' => $data['image_3'], 'class' => 'mb-2 mx-auto h-16 w-16 object-cover rounded-full', 'placeholderClass' => 'mb-2 mx-auto h-16 w-16 object-cover rounded-full'])
                    @endif
                    </div>
              </div>
          </div>
          <div class="flex justify-center lg:hidden mt-8">
            <span class="w-14 h-14 p-3 mr-5 rounded-full bg-(--b-surface) hover:bg-(--b-surface)">
              <svg class="text-(--b-text)" xmlns="http://www.w3.org/2000/svg" fill="none" viewbox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
              </svg>
            </span>
            <span class="w-14 h-14 p-3 rounded-full bg-(--b-surface) hover:bg-(--b-surface)">
              <svg class="text-(--b-text)" xmlns="http://www.w3.org/2000/svg" fill="none" viewbox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
              </svg>
            </span>
          </div>
      </div>
      <span class="shrink-0 hidden lg:block w-16 h-16 p-5 rounded-full bg-(--b-surface) hover:bg-(--b-surface)">
        <svg class="text-(--b-text)" xmlns="http://www.w3.org/2000/svg" fill="none" viewbox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
        </svg>
      </span>
    </div>
  </div>
</div>
