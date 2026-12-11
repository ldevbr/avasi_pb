<div class="relative overflow-x-clip">
  <div class="absolute inset-0">
    <svg class="mt-20 mx-auto" width="236" height="179" viewbox="0 0 236 179" fill="none" xmlns="http://www.w3.org/2000/svg">
      <path d="M137.922 179V105.807L203.052 0H236L193.091 93.6716L226.422 95.5678V179H137.922ZM0 179V105.807L65.513 0H98.461L55.5519 93.6716L88.5 95.5678V179H0Z" fill="white"></path>
    </svg>
  </div>
  <div class="relative container px-4 mx-auto">
    <div class="flex items-center justify-between">
      <span class="hidden lg:block w-14 h-14 mr-5 border-2 border-(--b-accent) hover:bg-(--b-accent)/10 text-(--b-accent)">
        <svg class="mx-auto" width="12" height="16" viewbox="0 0 12 16" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M8.75 0L11.25 2.5L5.75 8L11.25 13.5L8.75 16L0.75 8L8.75 0Z" fill="currentColor"></path>
        </svg>
      </span>
      <div class="max-w-3xl w-full mx-auto mt-10 text-center">
        <div class="overflow-hidden">
            <div class="flex -m-5 overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
              <div class="shrink-0 w-full p-5 snap-start">
                    <h2 class="mb-8 max-w-2xl mx-auto text-4xl font-semibold font-heading text-(--b-accent)">{{ $data['title'] }}</h2>
                    @foreach ($data['testimonials'] as $item)
                    <p class="mb-12 text-lg text-(--b-text)">{{ $item['quote'] }}</p>
                    @endforeach
                    @if ($elements['image'])
                    @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'mb-6 mx-auto h-20 w-20 object-cover object-top', 'placeholderClass' => 'mb-6 mx-auto h-20 w-20 object-cover object-top'])
                    @endif
                    </div>
                <div class="shrink-0 w-full p-5 snap-start">
                    @if ($elements['subtitle'] && filled($data['subtitle']))
                    <h2 class="mb-8 max-w-2xl mx-auto text-4xl font-semibold font-heading text-(--b-accent)">{{ $data['subtitle'] }}</h2>
                    @endif
                    @if ($elements['items'] && filled($data['items']))
                    @foreach ($data['items'] as $item)
                    <p class="mb-12 text-lg text-(--b-text)">{{ $item['text'] }}</p>
                    @endforeach
                    @endif
                    @if ($elements['image_2'])
                    @include('page-builder.partials.image', ['image' => $data['image_2'], 'class' => 'mb-6 mx-auto h-20 w-20 object-cover object-top', 'placeholderClass' => 'mb-6 mx-auto h-20 w-20 object-cover object-top'])
                    @endif
                    </div>
                <div class="shrink-0 w-full p-5 snap-start">
                    @if ($elements['extra_text'] && filled($data['extra_text']))
                    <h2 class="mb-8 max-w-2xl mx-auto text-4xl font-semibold font-heading text-(--b-accent)">{{ $data['extra_text'] }}</h2>
                    @endif
                    @if ($elements['items_2'] && filled($data['items_2']))
                    @foreach ($data['items_2'] as $item)
                    <p class="mb-12 text-lg text-(--b-text)">{{ $item['text'] }}</p>
                    @endforeach
                    @endif
                    @if ($elements['image_3'])
                    @include('page-builder.partials.image', ['image' => $data['image_3'], 'class' => 'mb-6 mx-auto h-20 w-20 object-cover object-top', 'placeholderClass' => 'mb-6 mx-auto h-20 w-20 object-cover object-top'])
                    @endif
                    </div>
            </div>
        </div>
        <div class="lg:hidden mt-8">
          <span class="w-14 h-14 mr-2 border-2 border-(--b-accent) text-(--b-accent)">
            <svg class="mx-auto" width="12" height="16" viewbox="0 0 12 16" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M8.75 0L11.25 2.5L5.75 8L11.25 13.5L8.75 16L0.75 8L8.75 0Z" fill="currentColor"></path>
            </svg>
          </span>
          <span class="w-14 h-14 border-2 border-(--b-accent) text-(--b-accent)">
            <svg class="mx-auto" width="12" height="16" viewbox="0 0 12 16" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M3.25 0L0.75 2.5L6.25 8L0.75 13.5L3.25 16L11.25 8L3.25 0Z" fill="currentColor"></path>
            </svg>
          </span>
        </div>
      </div>
      <span class="hidden lg:block w-14 h-14 border-2 border-(--b-accent) hover:bg-(--b-accent)/10 text-(--b-accent)">
        <svg class="mx-auto" width="12" height="16" viewbox="0 0 12 16" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M3.25 0L0.75 2.5L6.25 8L0.75 13.5L3.25 16L11.25 8L3.25 0Z" fill="currentColor"></path>
        </svg>
      </span>
    </div>
  </div>
</div>
