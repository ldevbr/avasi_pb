<div class="overflow-hidden overflow-x-clip">
  <div class="bg-(--b-heading) py-2.5 px-4 text-(--b-background)">
    <div class="flex items-center justify-center">
      <x-pb::button :pb="$pb" :button="$data['button']" class="flex items-center gap-4 group"><x-slot:after><div class="w-auto"><div class="w-6 h-6 rounded-full border border-(--b-text)/20 flex items-center justify-center"><svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewbox="0 0 12 12" fill="none"><path fill-rule="evenodd" clip-rule="evenodd" d="M6 1L5.2825 1.6965L9.086 5.5H1V6.5H9.086L5.293 10.293L6 11L11 6L6 1Z" fill="currentColor"></path></svg></div></div></x-slot:after></x-pb::button>
    </div>
  </div>
  <nav class="px-10 py-7">
    <div class="relative flex items-center justify-between">
      @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
      <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-10">
      @else
      <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
      @endif
      @if ($elements['menu'])
      <div class="hidden xl:flex xl:justify-center gap-16 xl:absolute xl:w-full xl:top-1/2 xl:left-1/2 xl:transform xl:-translate-y-1/2 xl:-translate-x-1/2">@foreach ($pb->menu($data['menu']) as $link)
@continue (! $link['show_desktop'])
<a href="{{ $link['href'] ?? '#' }}" class="inline-block text-lg tracking-tight font-medium transition duration-200" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a>
@endforeach</div>
      @endif
      <div class="relative hidden xl:flex items-center gap-2">
        @if ($elements['secondary_button'])
        @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary inline-flex justify-center items-center text-center h-12 p-5 font-medium tracking-tight text-lg bg-transparent border'])
        @endif
        @if ($elements['link'])
        @include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'pb-btn-secondary inline-flex justify-center items-center text-center h-12 p-5 font-medium tracking-tight text-lg bg-transparent border'])
        @endif</div>
    </div>
  </nav>
</div>
