<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap justify-between items-end -mx-4 mb-12">
      <div class="w-full xl:w-1/2 px-4 mb-8 xl:mb-0">
        @if ($elements['badge'] && filled($data['badge']))
        <span class="text-sm font-semibold uppercase">{{ $data['badge'] }}</span>
        @endif
        <h2 class="max-w-xl font-heading text-3xl sm:text-4xl text-(--b-heading)">{{ $data['title'] }}</h2>
      </div>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <div class="w-full xl:w-auto px-4">
        <p class="max-w-lg leading-7">{{ $data['subtitle'] }}</p>
      </div>
      @endif
    </div>
    <div class="flex flex-wrap items-center -mx-4">
      <div class="w-full lg:w-1/3 px-4 mb-8 lg:mb-0">
        @if ($elements['extra_text'] && filled($data['extra_text']))
        <h4 class="font-medium mb-6 text-(--b-heading)">{{ $data['extra_text'] }}</h4>
        @endif
        @if ($elements['items'] && filled($data['items']))
        <ul>
          @foreach ($data['items'] as $item)
          <li class="flex items-center mb-4">
            <svg width="20" height="20" viewbox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M5.5 10.5L8.5 13.5L14.5 7" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
              <circle cx="10" cy="10" r="9" stroke="currentColor" stroke-width="1.5"></circle>
            </svg>
            <span class="ml-4">{{ $item['text'] }}</span>
          </li>
          @endforeach
          </ul>
        @endif
      </div>
      @foreach ($data['plans'] as $item)
      <div class="w-full md:w-1/2 lg:w-1/3 px-4 mb-8 md:mb-0">
        <div class="py-12 px-8 text-center bg-(--b-background) rounded-md">
          <span class="font-heading font-medium text-lg">{{ $item['name'] }}</span>
          <div class="flex items-start justify-center mt-4 mb-4">{{ $item['price'] }}</div>
          <span>{{ $item['period'] }}</span>
          @include('page-builder.partials.button', ['button' => $item['button'], 'class' => 'pb-btn block py-4 px-6 mt-18 mb-8 text-center font-heading font-medium text-base border'])
          <span>{{ $item['text'] }}</span>
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
