<div class="overflow-x-clip">
  <div class="relative container px-4 mx-auto">
    <span class="absolute top-0 left-0 z-10 ml-12 lg:ml-32 -mt-20">
      <svg class="text-(--b-accent) h-32 w-32" viewbox="0 0 146 111" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M84.0714 110V110.5H84.5714H138.196H138.696V110V59.1949V58.7227L138.225 58.6957L118.758 57.5828L144.455 1.20738L144.777 0.5H144H124.036H123.756L123.609 0.73884L84.1451 65.1689L84.0714 65.2891V65.4301V110ZM0.5 110V110.5H1H54.625H55.125V110V59.1949V58.723L54.6539 58.6958L35.4185 57.5833L61.1157 1.20738L61.4381 0.5H60.6607H40.6964H40.4172L40.2707 0.737725L0.57431 65.1678L0.5 65.2884V65.4301V110Z" stroke="currentColor"></path>
      </svg>
    </span>
    <div class="relative flex flex-wrap items-center bg-(--b-background) clip-path-right-top-sm -mx-3">
      <div class="w-full lg:w-3/5 px-3">
        <div class="max-w-sm mx-auto py-20 lg:py-0">
          <h3 class="mb-3 text-3xl font-bold text-(--b-accent)">{{ $data['title'] }}</h3>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="mb-10 text-(--b-text)">{{ $data['subtitle'] }}</p>
          @endif
          @if ($elements['items'] && filled($data['items']))
          <div class="max-w-max ml-auto">
            @foreach ($data['items'] as $item)
            <p class="mb-1 text-lg text-(--b-accent) font-semibold">{{ $item['text'] }}</p>
            @endforeach
            </div>
          @endif
        </div>
      </div>
      @if ($elements['image'])
      <div class="w-full lg:w-2/5">
        @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'w-full lg:w-auto h-96 object-cover', 'placeholderClass' => 'w-full lg:w-auto h-96 object-cover'])
      </div>
      @endif
    </div>
  </div>
</div>
