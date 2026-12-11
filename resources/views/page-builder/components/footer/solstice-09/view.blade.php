<div class="overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="rounded-t-3xl px-10">
      <div class="flex justify-between flex-wrap gap-8">
        <div>
          @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
          <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="mb-6">
          @else
          <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
          @endif
          @if ($elements['copyright'] && filled($data['copyright']))
          <p class="text-(--b-text) text-sm">{{ $data['copyright'] }}</p>
          @endif
        </div>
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
          <ul class="flex flex-col gap-6 p-4">
            @if ($elements['extra_text'] && filled($data['extra_text']))
            <li class="text-(--b-heading) font-medium">{{ $data['extra_text'] }}</li>
            @endif
            @if ($elements['link_3'])
            <li>@include('page-builder.partials.button', ['button' => $data['link_3'], 'class' => 'text-(--b-text) hover:text-(--b-heading) transition duration-200'])</li>
            @endif
            @if ($elements['link_4'])
            <li>@include('page-builder.partials.button', ['button' => $data['link_4'], 'class' => 'text-(--b-text) hover:text-(--b-heading) transition duration-200'])</li>
            @endif
            @if ($elements['link_5'])
            <li>@include('page-builder.partials.button', ['button' => $data['link_5'], 'class' => 'text-(--b-text) hover:text-(--b-heading) transition duration-200'])</li>
            @endif
          </ul>
        </div>
      </div>
    </div>
  </div>
</div>
