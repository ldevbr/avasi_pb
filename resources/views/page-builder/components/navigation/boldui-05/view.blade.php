<div class="relative overflow-hidden overflow-x-clip">
  <nav class="relative flex px-16 justify-between border-b">
    <div class="pr-14 py-8 lg:border-r">
      @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
      <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-8">
      @else
      <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
      @endif
    </div>
    <div class="hidden lg:flex items-center pl-16 py-8 border-l">
      <div class="flex">
        @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'inline-block text-(--b-heading) hover:underline font-heading'])
        @if ($elements['note'] && filled($data['note']))
        <span class="mx-2 text-(--b-heading)">{{ $data['note'] }}</span>
        @endif
        @if ($elements['secondary_button'])
        @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'inline-block text-(--b-heading) hover:underline font-heading'])
        @endif
      </div>
    </div>
  </nav>
</div>
