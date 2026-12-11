<div class="overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="flex flex-wrap -mx-4 pb-20 border-b border-(--b-text)/20">
      <div class="w-full lg:w-1/2 px-4 mb-12 lg:mb-0">
        <div class="max-w-xs sm:max-w-md">
          @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
          <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="block h-7">
          @else
          <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
          @endif
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="sm:text-xl text-(--b-text)">{{ $data['subtitle'] }}</p>
          @endif
        </div>
      </div>
      @if ($elements['items'] && filled($data['items']))
      @foreach ($data['items'] as $item)
      <div class="w-full sm:w-1/3 lg:w-2/12 px-4 mb-12 sm:mb-0">
        <div>
          <span class="inline-block font-bold text-transparent bg-clip-text bg-linear-to-r from-(--b-accent) via-(--b-accent) to-(--b-accent) mb-6">{{ $item['text'] }}</span>
          <ul class="list-unstyled mb-0">
            <li class="mb-4">@include('page-builder.partials.button', ['button' => $item['button'], 'class' => 'pb-btn-secondary inline-block font-bold text-transparent bg-clip-text'])</li>
            <li class="mb-4">@include('page-builder.partials.button', ['button' => $item['button_2'], 'class' => 'pb-btn-secondary inline-block font-bold text-transparent bg-clip-text'])</li>
            <li class="mb-4">@include('page-builder.partials.button', ['button' => $item['button_3'], 'class' => 'pb-btn-secondary inline-block font-bold text-transparent bg-clip-text'])</li>
            <li>@include('page-builder.partials.button', ['button' => $item['button_4'], 'class' => 'pb-btn-secondary inline-block font-bold text-transparent bg-clip-text'])</li>
          </ul>
        </div>
      </div>
      @endforeach
      @endif
      </div>
    <div class="pt-6">
      <div class="sm:flex items-center justify-between">
        @if ($elements['copyright'] && filled($data['copyright']))
        <span class="inline-block mb-8 sm:mb-0 mr-2 text-(--b-text)">{{ $data['copyright'] }}</span>
        @endif
        @if ($elements['image'])
        @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'block w-full', 'placeholderClass' => 'block w-full aspect-[4/3]'])
        @endif
      </div>
    </div>
  </div>
</div>
