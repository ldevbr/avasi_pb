<div class="overflow-x-clip">
  <nav class="relative p-2">
    <div class="flex py-6 px-6 md:px-12 items-center relative rounded-full border border-(--b-text)/20">
      @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
      <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-8 w-auto">
      @else
      <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
      @endif
      <div class="hidden lg:block ml-auto">
        @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary relative group inline-flex h-12 w-24 items-center justify-center border overflow-hidden'])
      </div>
    </div>
  </nav>
  <div class="max-w-sm">
    <nav class="relative pt-8 pb-8 bg-(--b-heading) h-full overflow-y-auto text-(--b-background)">
      <div class="flex flex-col px-6 h-full">
        @if ($elements['image'])
        <span class="inline-block text-2xl font-bold ml-8 mb-16">
          @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'w-full', 'placeholderClass' => 'w-full aspect-[4/3]'])
        </span>
        @endif
        <ul class="w-full mb-auto pb-16">
          <li class="group mb-6">
            <span class="inline-block text-left text-base font-medium text-(--b-background)">
              <div class="flex items-center">
                @if ($elements['note'] && filled($data['note']))
                <span class="mr-3">{{ $data['note'] }}</span>
                @endif
                <svg width="12" height="7" viewbox="0 0 12 7" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M11.332 0.999974L10.3887 0.0566406L6.66536 3.77997L5.9987 4.5L5.33203 3.77997L1.6087 0.0566402L0.665365 0.999974L5.9987 6.33331L11.332 0.999974Z" fill="currentColor"></path>
                </svg>
              </div>
            </span>
            @if ($elements['menu'])
            <div class="hidden group-hover:block pt-4">
              <div class="pl-6">@foreach ($pb->menu($data['menu']) as $link)
@continue (! $link['show_desktop'])
<a href="{{ $link['href'] ?? '#' }}" class="block mb-2 text-(--b-background)" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a>
@endforeach</div>
            </div>
            @endif
          </li>
          @if ($elements['secondary_button'])
          <li class="mb-6">@include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'inline-block text-base font-medium text-(--b-background)'])</li>
          @endif
          @if ($elements['link'])
          <li class="mb-6">@include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'inline-block text-base font-medium text-(--b-background)'])</li>
          @endif
          @if ($elements['link_2'])
          <li>@include('page-builder.partials.button', ['button' => $data['link_2'], 'class' => 'inline-block text-base font-medium text-(--b-background)'])</li>
          @endif
        </ul>
        <div class="w-full">
          @if ($elements['link_3'])
          @include('page-builder.partials.button', ['button' => $data['link_3'], 'class' => 'pb-btn-secondary relative group inline-flex h-12 w-full mb-4 items-center justify-center font-semibold border'])
          @endif
          @if ($elements['link_4'])
          @include('page-builder.partials.button', ['button' => $data['link_4'], 'class' => 'pb-btn relative inline-flex h-12 w-full mb-4 items-center justify-center font-semibold'])
          @endif
          @if ($elements['copyright'] && filled($data['copyright']))
          <p class="pl-2 text-sm">{{ $data['copyright'] }}</p>
          @endif
        </div>
      </div>
    </nav>
  </div>
</div>
