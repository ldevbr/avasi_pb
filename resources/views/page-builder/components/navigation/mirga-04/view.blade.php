<div class="overflow-hidden overflow-x-clip">
  <nav class="relative px-10 lg:pr-32 lg:pl-20">
    <div class="flex items-center justify-between">
      <div class="flex items-center justify-between w-full lg:w-auto">
        @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
        <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-10">
        @else
        <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
        @endif
      </div>
      <div class="hidden lg:flex items-center gap-5">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary inline-flex justify-center items-center text-center h-16 p-5 font-semibold tracking-tight text-lg bg-transparent border border-transparent'])
        @if ($elements['secondary_button'])
        @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary inline-flex justify-center items-center text-center h-16 p-5 font-semibold tracking-tight text-xl bg-transparent border'])
        @endif
      </div>
    </div>
  </nav>
</div>
