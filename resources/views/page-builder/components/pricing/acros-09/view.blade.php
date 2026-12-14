<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="max-w-xl mb-12">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="pb-eyebrow">{{ $data['badge'] }}</span>
      @endif
      <h2 class="pb-title text-(--b-heading)">{{ $data['title'] }}</h2>
    </div>
    <div class="pb-container max-w-md lg:max-w-4xl">
      @foreach ($data['plans'] as $item)
      <div class="pb-card pt-8 pb-7 px-6 sm:px-8 bg-(--b-background)">
        <div class="flex flex-wrap justify-between -mx-4">
          <div class="w-full lg:w-1/6 px-4 mb-8 lg:mb-0">
            <h4 class="pb-heading text-(--b-heading)">{{ $item['name'] }}</h4>
          </div>
          <div class="w-full lg:w-auto px-4 mb-8 lg:mb-0">
            <ul>
              @foreach ($pb->lines($item['features']) as $line)
              <li class="flex items-center mb-3">
                <svg width="20" height="20" viewbox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <circle cx="10" cy="10" r="9" fill="currentColor" stroke="currentColor" stroke-width="1.5"></circle>
                  <path d="M5.5 10.5L8.5 13.5L14.5 7" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
                <span class="ml-4 text-sm">{{ $line }}</span>
              </li>
              @endforeach
              </ul>
          </div>
          <div class="w-full lg:w-auto px-4">
            <div class="pb-card p-4 text-center bg-(--b-accent)/10">
              <div class="pb-price flex items-start justify-center mb-2">{{ $item['price'] }}</div>
              <span>{{ $item['period'] }}</span>
              @include('page-builder.partials.button', ['button' => $item['button'], 'class' => 'pb-btn-secondary mt-4'])
            </div>
          </div>
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
