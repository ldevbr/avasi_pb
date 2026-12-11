<div class="relative overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex items-center justify-between">
      <span class="hidden lg:block w-14 h-14 mr-5 rounded-full border hover:bg-(--b-surface)">
        <svg class="mx-auto" width="19" height="13" viewbox="0 0 19 13" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M9.30018 6.25122L18.2502 6.25122" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
          <path fill-rule="evenodd" clip-rule="evenodd" d="M9.30017 1.25024L1.36317 6.25124L9.30017 11.2522L9.30017 1.25024Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
        </svg>
      </span>
      <div class="overflow-hidden">
        <div class="max-w-3xl mx-auto text-center">
            @if ($elements['badge'] && filled($data['badge']))
            <span class="text-xs text-(--b-accent) font-semibold">{{ $data['badge'] }}</span>
            @endif
            <div class="flex -m-5 overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
                <div class="shrink-0 w-full p-5 snap-start">
                    <h2 class="mt-8 mb-10 text-4xl font-semibold font-heading text-(--b-heading)">{{ $data['title'] }}</h2>
                    @foreach ($data['testimonials'] as $item)
                    <p class="mb-12 text-xl text-(--b-text)">{{ $item['quote'] }}</p>
                    @endforeach
                    @if ($elements['image'])
                    @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'mb-8 mx-auto h-20 w-20 object-cover object-top rounded-full', 'placeholderClass' => 'mb-8 mx-auto h-20 w-20 object-cover object-top rounded-full'])
                    @endif
                    </div>
                <div class="shrink-0 w-full p-5 snap-start">
                    @if ($elements['subtitle'] && filled($data['subtitle']))
                    <h2 class="mt-8 mb-10 text-4xl font-semibold font-heading text-(--b-heading)">{{ $data['subtitle'] }}</h2>
                    @endif
                    @if ($elements['items'] && filled($data['items']))
                    @foreach ($data['items'] as $item)
                    <p class="mb-12 text-xl text-(--b-text)">{{ $item['text'] }}</p>
                    @endforeach
                    @endif
                    @if ($elements['image_2'])
                    @include('page-builder.partials.image', ['image' => $data['image_2'], 'class' => 'mb-8 mx-auto h-20 w-20 object-cover object-top rounded-full', 'placeholderClass' => 'mb-8 mx-auto h-20 w-20 object-cover object-top rounded-full'])
                    @endif
                    </div>
                <div class="shrink-0 w-full p-5 snap-start">
                    @if ($elements['extra_text'] && filled($data['extra_text']))
                    <h2 class="mt-8 mb-10 text-4xl font-semibold font-heading text-(--b-heading)">{{ $data['extra_text'] }}</h2>
                    @endif
                    @if ($elements['items_2'] && filled($data['items_2']))
                    @foreach ($data['items_2'] as $item)
                    <p class="mb-12 text-xl text-(--b-text)">{{ $item['text'] }}</p>
                    @endforeach
                    @endif
                    @if ($elements['image_3'])
                    @include('page-builder.partials.image', ['image' => $data['image_3'], 'class' => 'mb-8 mx-auto h-20 w-20 object-cover object-top rounded-full', 'placeholderClass' => 'mb-8 mx-auto h-20 w-20 object-cover object-top rounded-full'])
                    @endif
                    </div>
            </div>
        </div>
        <div class="max-w-3xl mx-auto text-center">
          <div class="lg:hidden mt-8">
            <span class="w-14 h-14 mr-5 rounded-full border hover:bg-(--b-surface)">
              <svg class="mx-auto" width="24" height="24" viewbox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M19 12L5 12" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                <path d="M12 19L5 12L12 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
              </svg>
            </span>
            <span class="w-14 h-14 rounded-full border hover:bg-(--b-surface)">
              <svg class="mx-auto" width="24" height="24" viewbox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M5 12L19 12" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                <path d="M12 5L19 12L12 19" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
              </svg>
            </span>
          </div>
        </div>
      </div>
      <span class="hidden lg:block w-14 h-14 rounded-full border hover:bg-(--b-surface)">
        <svg class="mx-auto" width="19" height="13" viewbox="0 0 19 13" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M9.69979 6.74878L0.749786 6.74878" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
          <path fill-rule="evenodd" clip-rule="evenodd" d="M9.6998 11.7498L17.6368 6.74876L9.6998 1.74776V11.7498Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
        </svg>
      </span>
    </div>
  </div>
</div>
