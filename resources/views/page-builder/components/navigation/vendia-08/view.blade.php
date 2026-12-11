<div class="relative overflow-x-clip">
  <nav class="relative px-6 lg:px-16 py-7 bg-(--b-heading) text-(--b-background)">
    <div class="flex justify-between items-center">
      @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
      <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-6">
      @else
      <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
      @endif
      <div class="lg:hidden">
        @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'flex items-center p-3 text-(--b-background) hover:text-(--b-accent)'])
      </div>
      <ul class="hidden absolute top-1/2 left-1/2 transform -translate-y-1/2 -translate-x-1/2 lg:flex lg:w-auto lg:space-x-12">
        @if ($elements['secondary_button'])
        <li>@include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'inline-block text-(--b-text) hover:text-(--b-background) font-medium'])</li>
        @endif
        @if ($elements['link'])
        <li>@include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'pb-btn inline-block font-bold text-transparent bg-clip-text'])</li>
        @endif
        @if ($elements['link_2'])
        <li>@include('page-builder.partials.button', ['button' => $data['link_2'], 'class' => 'inline-block text-(--b-text) hover:text-(--b-background) font-medium'])</li>
        @endif
        @if ($elements['link_3'])
        <li>@include('page-builder.partials.button', ['button' => $data['link_3'], 'class' => 'inline-block text-(--b-text) hover:text-(--b-background) font-medium'])</li>
        @endif
      </ul>
      <div class="hidden lg:inline-flex items-center">
        <span class="inline-block mr-6 text-(--b-background) hover:text-(--b-accent)">
          <svg width="20" height="20" viewbox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M17.5 17.5L12.5 12.5M14.1667 8.33333C14.1667 11.555 11.555 14.1667 8.33333 14.1667C5.11167 14.1667 2.5 11.555 2.5 8.33333C2.5 5.11167 5.11167 2.5 8.33333 2.5C11.555 2.5 14.1667 5.11167 14.1667 8.33333Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
          </svg>
        </span>
        @if ($elements['note'] && filled($data['note']))
        <span class="relative group inline-flex items-center w-full h-14 px-5 py-3 text-center font-bold text-(--b-background)/70 transition duration-200 overflow-hidden">
          <div class="relative flex items-center justify-center">{{ $data['note'] }}</div>
        </span>
        @endif
      </div>
    </div>
  </nav>
  <div class="hidden absolute top-0 left-0 right-0 mt-24 pt-12 pb-14 px-6 lg:px-16 bg-(--b-heading) z-50 text-(--b-background)">
    <div class="flex flex-wrap -mx-4">
      <div class="w-1/4 px-4">
        <div>
          <ul class="list-unstyled mb-0">
            @if ($elements['link_4'])
            <li class="mb-5">@include('page-builder.partials.button', ['button' => $data['link_4'], 'class' => 'pb-btn inline-block font-bold text-transparent bg-clip-text'])</li>
            @endif
            @if ($elements['link_5'])
            <li class="mb-5">@include('page-builder.partials.button', ['button' => $data['link_5'], 'class' => 'inline-block font-bold text-(--b-text)'])</li>
            @endif
            @if ($elements['link_6'])
            <li class="mb-5">@include('page-builder.partials.button', ['button' => $data['link_6'], 'class' => 'inline-block font-bold text-(--b-text)'])</li>
            @endif
            @if ($elements['link_7'])
            <li>@include('page-builder.partials.button', ['button' => $data['link_7'], 'class' => 'inline-block font-bold text-(--b-text)'])</li>
            @endif
          </ul>
        </div>
      </div>
      @if ($elements['items'] && filled($data['items']))
      <div class="w-3/4 px-4">
        <div class="flex flex-wrap -mb-6 -mx-4">
          @foreach ($data['items'] as $item)
          <div class="w-full xl:w-1/3 px-4 mb-6">
            <div class="flex items-start max-w-xs mx-auto xl:mx-0">
              @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'block w-full', 'placeholderClass' => 'block w-full aspect-[4/3]'])
              <div class="pl-8">
                <p class="font-medium text-(--b-background) mb-3">{{ $item['text'] }}</p>
                <x-pb::button :pb="$pb" :button="$item['button']" class="pb-btn inline-flex items-center font-bold text-transparent bg-clip-text"><x-slot:after><span class="text-(--b-accent)"><svg width="14" height="12" viewbox="0 0 14 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M8.33333 1.33333L13 6M13 6L8.33333 10.6667M13 6L1 5.99999" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path></svg></span></x-slot:after></x-pb::button>
              </div>
            </div>
          </div>
          @endforeach
          </div>
      </div>
      @endif
    </div>
  </div>
</div>
