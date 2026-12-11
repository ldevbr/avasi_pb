<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap items-center justify-between -mx-4 mb-14 lg:mb-8">
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <div class="w-full md:w-auto px-4 mb-8 md:mb-0 grow">
        <h2 class="text-7xl md:text-8xl font-heading font-bold leading-relaxed text-(--b-heading)">{{ $data['subtitle'] }}</h2>
      </div>
      @endif
      <div class="w-full md:w-auto px-4">
        <div class="flex items-center">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-block py-4 px-8 mr-4 text-lg leading-6 font-medium tracking-tighter font-heading text-center'])
          @if ($elements['secondary_button'])
          @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn inline-block py-4 px-8 text-lg leading-6 font-medium tracking-tighter font-heading text-center'])
          @endif
        </div>
      </div>
    </div>
    <div class="xl:w-4/5 border-t border-(--b-text)/20">
      @if ($elements['menu'])
      <ul class="relative flex flex-wrap items-center hidden">
        @foreach ($pb->menu($data['menu']) as $link)
        @continue (! $link['show_desktop'])
        <li class="relative w-1/2 sm:w-auto sm:mr-16 md:mr-28"><a href="{{ $link['href'] ?? '#' }}" class="inline-block font-heading font-medium text-(--b-accent) leading-10" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a></li>
        @endforeach
        </ul>
      @endif
      <ul class="relative flex flex-wrap items-center">
        @if ($elements['link'])
        <li class="relative w-1/2 sm:w-auto sm:pr-16 md:pr-28 border-t-2 border-(--b-accent)">@include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'inline-block font-heading font-medium text-(--b-accent) leading-10'])</li>
        @endif
        @if ($elements['link_2'])
        <li class="w-1/2 sm:w-auto sm:pr-16 md:pr-28 border-t-2 border-(--b-accent)">@include('page-builder.partials.button', ['button' => $data['link_2'], 'class' => 'inline-block font-heading font-medium text-(--b-text) hover:text-(--b-text) leading-10'])</li>
        @endif
        @if ($elements['link_3'])
        <li class="w-1/2 sm:w-auto sm:pr-16 md:pr-28 border-t-2 border-(--b-accent)">@include('page-builder.partials.button', ['button' => $data['link_3'], 'class' => 'inline-block font-heading font-medium text-(--b-text) hover:text-(--b-text) leading-10'])</li>
        @endif
        @if ($elements['link_4'])
        <li class="w-1/2 sm:w-auto sm:pr-16 md:pr-28 border-t-2 border-(--b-accent)">@include('page-builder.partials.button', ['button' => $data['link_4'], 'class' => 'inline-block font-heading font-medium text-(--b-text) hover:text-(--b-text) leading-10'])</li>
        @endif
      </ul>
    </div>
  </div>
</div>
