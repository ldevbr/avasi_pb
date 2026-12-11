<div class="overflow-hidden overflow-x-clip">
  <div class="bg-(--b-surface)">
    <div class="h-16 border-b border-(--b-text)/20"></div>
    @if ($elements['items'] && filled($data['items']))
    <div class="pt-12 pb-20 md:pb-40">
      <div class="container mx-auto px-4">
        <div class="flex flex-wrap -mx-4">
          @foreach ($data['items'] as $item)
          <div class="w-full sm:w-1/2 lg:w-1/4 p-4">
            <h2 class="text-xl font-medium mb-8 text-center tracking-tight text-(--b-heading)">{{ $item['text'] }}</h2>
            @if ($elements['menu'])
            <ul class="flex flex-col gap-4 items-center">
              @foreach ($pb->menu($data['menu']) as $link)
              <li><a href="{{ $link['href'] ?? '#' }}" class="text-(--b-text) font-medium hover:text-(--b-text) tracking-tight transition duration-200" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a></li>
              @endforeach
              </ul>
            @endif
          </div>
          @endforeach
          </div>
      </div>
    </div>
    @endif
  </div>
  <div class="bg-(--b-background) py-6">
    <div class="container mx-auto px-4">
      <div class="flex justify-between flex-wrap gap-6">
        <div class="flex items-center gap-6 sm:gap-12 flex-wrap">
          @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
          <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-8 w-auto">
          @else
          <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
          @endif
          @if ($elements['copyright'] && filled($data['copyright']))
          <p class="text-(--b-text) font-medium tracking-tight">{{ $data['copyright'] }}</p>
          @endif
        </div>
        <div class="flex items-center gap-12 flex-wrap">
          @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'text-(--b-text) font-medium hover:text-(--b-text) tracking-tight transition duration-200'])
          @if ($elements['secondary_button'])
          @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'text-(--b-text) font-medium hover:text-(--b-text) tracking-tight transition duration-200'])
          @endif
          @if ($elements['link'])
          @include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'text-(--b-text) font-medium hover:text-(--b-text) tracking-tight transition duration-200'])
          @endif
          <div class="flex items-center gap-6 flex-wrap">
            @if ($elements['link_2'])
            @include('page-builder.partials.button', ['button' => $data['link_2'], 'class' => 'font-medium tracking-tight transition duration-200'])
            @endif
            <span class="relative">
              <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewbox="0 0 40 40" fill="none"><circle cx="20" cy="20" r="19.5" transform="rotate(90 20 20)" fill="white" stroke="currentColor"></circle></svg>
              <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewbox="0 0 20 20" fill="none">
                  <path d="M6.41225 12.1235L9.60066 8.93506L12.7891 12.1235" stroke="currentColor" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
              </div>
            </span>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
