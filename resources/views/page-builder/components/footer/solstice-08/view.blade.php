<div class="overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="flex items-start justify-between flex-wrap gap-8 mb-36">
      @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
      <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-8 w-auto">
      @else
      <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
      @endif
      <div class="flex flex-wrap gap-8 -mx-4">
        @if ($elements['items'] && filled($data['items']))
        @foreach ($data['items'] as $item)
        <ul class="flex flex-col gap-6 p-4">
          <li class="text-(--b-heading) font-medium">{{ $item['text'] }}</li>
          <li>@include('page-builder.partials.button', ['button' => $item['button'], 'class' => 'text-(--b-text) hover:text-(--b-heading) transition duration-200'])</li>
          <li>@include('page-builder.partials.button', ['button' => $item['button_2'], 'class' => 'text-(--b-text) hover:text-(--b-heading) transition duration-200'])</li>
          <li>@include('page-builder.partials.button', ['button' => $item['button_3'], 'class' => 'text-(--b-text) hover:text-(--b-heading) transition duration-200'])</li>
          <li>@include('page-builder.partials.button', ['button' => $item['button_4'], 'class' => 'text-(--b-text) hover:text-(--b-heading) transition duration-200'])</li>
        </ul>
        @endforeach
        @endif
        <ul class="flex flex-col gap-6 p-4">
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <li class="text-(--b-heading) font-medium">{{ $data['subtitle'] }}</li>
          @endif
          <li>@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'text-(--b-text) hover:text-(--b-heading) transition duration-200'])</li>
          @if ($elements['secondary_button'])
          <li>@include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'text-(--b-text) hover:text-(--b-heading) transition duration-200'])</li>
          @endif
          <li class="flex items-center flex-wrap gap-2">
            @if ($elements['link'])
            @include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'text-(--b-text) hover:text-(--b-heading) transition duration-200'])
            @endif
            @if ($elements['note'] && filled($data['note']))
            <div class="bg-(--b-accent) py-1 px-2 rounded-md text-(--b-button-text) text-xs font-bold font-heading uppercase">{{ $data['note'] }}</div>
            @endif
          </li>
          @if ($elements['link_2'])
          <li>@include('page-builder.partials.button', ['button' => $data['link_2'], 'class' => 'text-(--b-text) hover:text-(--b-heading) transition duration-200'])</li>
          @endif
        </ul>
        </div>
    </div>
    @if ($elements['copyright'] && filled($data['copyright']))
    <p class="text-(--b-text) text-sm text-center">{{ $data['copyright'] }}</p>
    @endif
  </div>
</div>
