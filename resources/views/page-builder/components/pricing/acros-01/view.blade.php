<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-wrap justify-between items-center -mx-4 mb-10">
      <div class="w-full lg:w-2/3 px-4 mb-8 lg:mb-0">
        @if ($elements['badge'] && filled($data['badge']))
        <span class="pb-eyebrow">{{ $data['badge'] }}</span>
        @endif
        <h2 class="pb-title max-w-xl text-(--b-heading)">{{ $data['title'] }}</h2>
      </div>
      <div class="w-full lg:w-auto px-4">
        <div class="pb-card inline-flex items-center p-2 bg-(--b-surface)">
            @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-link inline-block px-8 pt-2 pb-3 rounded-xs'])
            @if ($elements['secondary_button'])
            @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-link inline-block px-8 pt-2 pb-3 rounded-xs'])
            @endif
        </div>
      </div>
    </div>
    <div class="pb-container max-w-md">
      <div class="flex flex-wrap items-center">
        @foreach ($data['plans'] as $item)
        <div class="w-full lg:w-1/3">
          <div class="pb-card p-8 bg-(--b-background)">
            <div class="text-center mb-20">
              <span class="pb-heading">{{ $item['name'] }}</span>
              <div class="pb-price flex items-start justify-center mt-2">{{ $item['price'] }}</div>
            </div>
            <ul class="mb-8">
              @foreach ($pb->lines($item['features']) as $line)
              <li class="flex items-center mb-3">
                <svg width="20" height="20" viewbox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M5.5 10.5L8.5 13.5L14.5 7" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                  <circle cx="10" cy="10" r="9" stroke="currentColor" stroke-width="1.5"></circle>
                </svg>
                <span class="ml-4 text-sm">{{ $line }}</span>
              </li>
              @endforeach
              </ul>
            @include('page-builder.partials.button', ['button' => $item['button'], 'class' => 'pb-btn-secondary'])
          </div>
        </div>
        @endforeach
        </div>
    </div>
  </div>
</div>
