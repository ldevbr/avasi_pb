<div class="overflow-hidden overflow-x-clip">
  <div class="flex items-center justify-between px-8">
    <div class="w-auto">
      <div class="flex flex-wrap items-center">
        <div class="w-auto mr-14">@if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
<img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-8 w-auto">
@else
<span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
@endif</div>
      </div>
    </div>
    <div class="w-auto">
      <div class="flex flex-wrap items-center">
        @if ($elements['menu'])
        <div class="w-auto hidden lg:block">
          <ul class="flex items-center mr-10">
            @foreach ($pb->menu($data['menu']) as $link)
            @continue (! $link['show_desktop'])
            <li class="font-heading mr-9 text-(--b-background) hover:text-(--b-background) text-lg"><a href="{{ $link['href'] ?? '#' }}" class="" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a></li>
            @endforeach
            </ul>
        </div>
        @endif
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <div class="w-auto hidden lg:block">
          <span class="group relative p-0.5 font-heading block w-full md:w-auto text-lg text-(--b-background) font-medium bg-gradient-cyan overflow-hidden rounded-10">
            <div class="py-2 px-5 bg-(--b-heading) rounded-lg text-(--b-background)">
              <p class="relative z-10">{{ $data['subtitle'] }}</p>
            </div>
          </span>
        </div>
        @endif
        <div class="w-auto lg:hidden">
        </div>
      </div>
    </div>
  </div>
</div>
