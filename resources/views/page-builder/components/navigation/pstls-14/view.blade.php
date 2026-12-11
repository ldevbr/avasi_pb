<div class="overflow-x-clip">
  <nav class="py-10 bg-(--b-heading) text-(--b-background)">
    <div class="container px-4 mx-auto">
      <div class="flex items-center justify-between relative">
        @if ($elements['image'])
        <span class="hidden lg:block py-3 px-4 bg-(--b-heading) hover:bg-(--b-heading) text-(--b-background)">@include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'w-full', 'placeholderClass' => 'w-full aspect-[4/3]'])</span>
        @endif@if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
<img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-8 w-auto">
@else
<span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
@endif
      </div>
    </div>
  </nav>
  <div class="max-w-xs">
    <nav class="relative flex flex-col h-full p-8 bg-(--b-background)">
      @if ($elements['image_2'])
      <div class="flex items-center justify-between mb-12">
        <span class="items-center">@include('page-builder.partials.image', ['image' => $data['image_2'], 'class' => 'w-full', 'placeholderClass' => 'w-full aspect-[4/3]'])</span>
      </div>
      @endif
      @if ($elements['menu'])
      <div>
        <ul>
          @foreach ($pb->menu($data['menu']) as $link)
          @continue (! $link['show_desktop'])
          <li class="py-3"><a href="{{ $link['href'] ?? '#' }}" class="inline-block font-bold hover:text-(--b-heading)" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a></li>
          @endforeach
          </ul>
      </div>
      @endif
      <div class="mt-auto">
        <div>@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'block py-3 text-center font-bold'])
          @if ($elements['secondary_button'])
          @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary block px-8 py-3 text-center font-bold'])
          @endif
        </div>
      </div>
    </nav>
  </div>
</div>
