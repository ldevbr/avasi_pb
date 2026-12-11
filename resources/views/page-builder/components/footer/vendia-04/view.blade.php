<div class="overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="max-w-4xl mx-auto text-center">
      <div class="pb-9 border-b border-(--b-text)/20">
        @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
        <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="block h-9">
        @else
        <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
        @endif
        <div class="flex flex-wrap -mx-4 -mb-4 justify-center items-center">
          <div class="w-full sm:w-1/2 md:w-auto px-4 xl:px-8 mb-4">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary inline-block font-bold text-transparent bg-clip-text'])</div>
          @if ($elements['secondary_button'])
          <div class="w-full sm:w-1/2 md:w-auto px-4 xl:px-8 mb-4">@include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary inline-block font-bold text-transparent bg-clip-text'])</div>
          @endif
          @if ($elements['link'])
          <div class="w-full sm:w-1/2 md:w-auto px-4 xl:px-8 mb-4">@include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'pb-btn-secondary inline-block font-bold text-transparent bg-clip-text'])</div>
          @endif
          @if ($elements['link_2'])
          <div class="w-full sm:w-1/2 md:w-auto px-4 xl:px-8 mb-4">@include('page-builder.partials.button', ['button' => $data['link_2'], 'class' => 'pb-btn-secondary inline-block font-bold text-transparent bg-clip-text'])</div>
          @endif
          @if ($elements['link_3'])
          <div class="w-full sm:w-1/2 md:w-auto px-4 xl:px-8 mb-4">@include('page-builder.partials.button', ['button' => $data['link_3'], 'class' => 'pb-btn-secondary inline-block font-bold text-transparent bg-clip-text'])</div>
          @endif
        </div>
      </div>
      @if ($elements['copyright'] && filled($data['copyright']))
      <p class="mt-8 text-(--b-text)">{{ $data['copyright'] }}</p>
      @endif
    </div>
  </div>
</div>
