<div class="overflow-hidden overflow-x-clip">
  <div class="flex items-center justify-between px-8">
    <div class="w-auto">
      <div class="flex flex-wrap items-center">
        <div class="w-auto mr-14">@if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
<img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-8 w-auto max-w-44 object-contain">
@else
<span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
@endif</div>
        @if ($elements['menu'])
        <div class="w-auto hidden lg:block">
          <ul class="flex items-center mr-10">
            @foreach ($pb->menu($data['menu']) as $link)
            @continue (! $link['show_desktop'])
            <li class="font-heading mr-9 text-(--b-heading) hover:text-(--b-heading) text-lg"><a href="{{ $link['href'] ?? '#' }}" class="pb-nav-link" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a></li>
            @endforeach
            </ul>
        </div>
        @endif
      </div>
    </div>
    <div class="w-auto">
      <div class="flex flex-wrap items-center">
        <div class="w-auto hidden lg:block">
          <div class="flex flex-wrap">
            <div class="w-auto">
              @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-link block py-2 px-5 mr-5'])
            </div>
            @if ($elements['note'] && filled($data['note']))
            <div class="w-auto">
              <div class="pb-card group relative p-0.5 font-heading block w-full md:w-auto text-lg text-(--b-background)/50 font-medium bg-(--b-heading) overflow-hidden">
                <div class="pb-card py-2 px-5 bg-(--b-background)">
                  <p class="relative z-10 group-hover:text-(--b-background)">{{ $data['note'] }}</p>
                </div>
              </div>
            </div>
            @endif
          </div>
        </div>
        </div>
    </div>
  @include('page-builder.partials.nav-toggle', ['menu' => $elements['menu'] ? $data['menu'] : null, 'button' => $data['button'] ?? null, 'class' => 'lg:hidden'])
</div>
</div>
