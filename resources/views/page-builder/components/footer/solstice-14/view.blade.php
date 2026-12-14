<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="flex items-start justify-between flex-wrap gap-8 mb-40">
      @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
      <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-8 w-auto max-w-44 object-contain">
      @else
      <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
      @endif
      <div class="flex flex-wrap gap-4 -mx-4">
        @if ($elements['items'] && filled($data['items']))
        @foreach ($data['items'] as $item)
        <ul class="flex flex-col gap-6 p-4">
          <li class="text-(--b-heading)">{{ $item['text'] }}</li>
          <li>@include('page-builder.partials.button', ['button' => $item['button'], 'class' => 'pb-link transition duration-200'])</li>
          <li>@include('page-builder.partials.button', ['button' => $item['button_2'], 'class' => 'pb-link transition duration-200'])</li>
          <li>@include('page-builder.partials.button', ['button' => $item['button_3'], 'class' => 'pb-link transition duration-200'])</li>
          <li>@include('page-builder.partials.button', ['button' => $item['button_4'], 'class' => 'pb-link transition duration-200'])</li>
        </ul>
        @endforeach
        @endif
        <ul class="flex flex-col gap-6 p-4">
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <li class="text-(--b-heading)">{{ $data['subtitle'] }}</li>
          @endif
          <li>@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-link transition duration-200'])</li>
          @if ($elements['secondary_button'])
          <li>@include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-link transition duration-200'])</li>
          @endif
          <li class="flex items-center flex-wrap gap-2">
            @if ($elements['link'])
            @include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'pb-link transition duration-200'])
            @endif
            @if ($elements['note'] && filled($data['note']))
            <div class="text-sm pb-card bg-(--b-heading) border border-(--b-text)/20 py-1 px-2 text-(--b-background) uppercase">{{ $data['note'] }}</div>
            @endif
          </li>
          @if ($elements['link_2'])
          <li>@include('page-builder.partials.button', ['button' => $data['link_2'], 'class' => 'pb-link transition duration-200'])</li>
          @endif
        </ul>
        </div>
      @if ($elements['items_2'] && filled($data['items_2']))
      <div class="flex flex-col gap-6 p-4">
        @foreach ($data['items_2'] as $item)
        <div class="bg-(--b-heading) py-1 pl-1 pr-8 rounded-full flex items-center gap-4 flex-wrap hover:bg-(--b-heading)/10 transition duration-200 group text-(--b-background)">
          <div class="bg-(--b-heading)/10 rounded-full w-12 h-12 flex items-center justify-center">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewbox="0 0 24 24" fill="none">
              <path d="M22.46 6C21.69 6.35 20.86 6.58 20 6.69C20.88 6.16 21.56 5.32 21.88 4.31C21.05 4.81 20.13 5.16 19.16 5.36C18.37 4.5 17.26 4 16 4C13.65 4 11.73 5.92 11.73 8.29C11.73 8.63 11.77 8.96 11.84 9.27C8.28004 9.09 5.11004 7.38 3.00004 4.79C2.63004 5.42 2.42004 6.16 2.42004 6.94C2.42004 8.43 3.17004 9.75 4.33004 10.5C3.62004 10.5 2.96004 10.3 2.38004 10V10.03C2.38004 12.11 3.86004 13.85 5.82004 14.24C5.19077 14.4122 4.53013 14.4362 3.89004 14.31C4.16165 15.1625 4.69358 15.9084 5.41106 16.4429C6.12854 16.9775 6.99549 17.2737 7.89004 17.29C6.37367 18.4904 4.49404 19.1393 2.56004 19.13C2.22004 19.13 1.88004 19.11 1.54004 19.07C3.44004 20.29 5.70004 21 8.12004 21C16 21 20.33 14.46 20.33 8.79C20.33 8.6 20.33 8.42 20.32 8.23C21.16 7.63 21.88 6.87 22.46 6Z" fill="white"></path>
            </svg>
          </div>
          <p class="text-sm group-hover:text-(--b-heading) transition duration-200">{{ $item['text'] }}</p>
        </div>
        @endforeach
        </div>
      @endif
    </div>
    @if ($elements['copyright'] && filled($data['copyright']))
    <p class="text-sm text-(--b-heading) text-right">{{ $data['copyright'] }}</p>
    @endif
  </div>
</div>
