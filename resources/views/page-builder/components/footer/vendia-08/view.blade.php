<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="max-w-md lg:max-w-none mx-auto">
      <div class="flex flex-wrap -mx-4">
        <div class="w-full lg:w-1/3 px-4 mb-12 lg:mb-0">
          @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
          <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="block h-7 w-auto max-w-44 object-contain">
          @else
          <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
          @endif
        </div>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <div class="w-full lg:w-1/3 px-4 mb-12 lg:mb-0">
          <p class="max-w-md lg:mx-auto text-(--b-text)">{{ $data['subtitle'] }}</p>
        </div>
        @endif
        <div class="w-full lg:w-1/3 px-4">
          <div class="flex flex-wrap lg:justify-end">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn mr-12 text-transparent bg-clip-text'])
            @if ($elements['secondary_button'])
            @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn text-transparent bg-clip-text'])
            @endif
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
