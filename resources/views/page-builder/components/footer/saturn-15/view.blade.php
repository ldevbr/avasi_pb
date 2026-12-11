<div class="relative overflow-hidden overflow-x-clip">
  @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
  <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="absolute top-0 left-0 min-w-max sm:min-w-0 w-112 sm:w-full h-full">
  @else
  <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
  @endif
  <div class="relative container px-4 mx-auto">
    <div class="max-w-3xl mb-24 sm:mb-52 pr-8 sm:pr-0">
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <h1 class="font-heading text-4xl sm:text-5xl md:text-6xl font-semibold text-(--b-background) mb-20">{{ $data['subtitle'] }}</h1>
      @endif
      <div class="sm:flex items-center">
        <div class="sm:flex mb-6 sm:mb-0 sm:mr-12 items-center">
          @if ($elements['image'])
          <div class="flex mb-3 sm:mb-0 sm:mr-3 items-center justify-center w-12 h-12 bg-(--b-accent) rounded-full">
            @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'w-full', 'placeholderClass' => 'w-full aspect-[4/3]'])
          </div>
          @endif
          <div>
            @if ($elements['extra_text'] && filled($data['extra_text']))
            <span class="block text-(--b-accent)">{{ $data['extra_text'] }}</span>
            @endif
            @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
            <span class="block text-(--b-accent)">{{ $data['extra_text_2'] }}</span>
            @endif
          </div>
        </div>
        <div class="sm:flex items-center">
          @if ($elements['image_2'])
          <div class="flex mb-3 sm:mb-0 sm:mr-3 items-center justify-center w-12 h-12 bg-(--b-accent) rounded-full">
            @include('page-builder.partials.image', ['image' => $data['image_2'], 'class' => 'w-full', 'placeholderClass' => 'w-full aspect-[4/3]'])
          </div>
          @endif
          @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
          <div>
            <span class="block text-(--b-accent)">{{ $data['extra_text_3'] }}</span>
          </div>
          @endif
        </div>
      </div>
    </div>
    <div class="pt-10 border-t-2 border-(--b-text)/50">
      <div class="sm:flex items-center justify-between">
        @if ($elements['copyright'] && filled($data['copyright']))
        <span class="inline-block mb-4 sm:mb-0 text-(--b-background)">{{ $data['copyright'] }}</span>
        @endif
        @if ($elements['menu'])
        <div class="sm:flex mb-6 sm:mb-0 items-center">@foreach ($pb->menu($data['menu']) as $link)
<a href="{{ $link['href'] ?? '#' }}" class="inline-block mr-6 sm:mr-12 text-(--b-background) hover:text-(--b-background)" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a>
@endforeach</div>
        @endif
      </div>
    </div>
  </div>
</div>
