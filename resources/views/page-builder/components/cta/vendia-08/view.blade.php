<div class="overflow-x-clip">
  <div class="container mx-auto px-4">
    <h3 class="font-heading text-center text-4xl sm:text-5xl font-bold text-(--b-heading) mb-16">{{ $data['title'] }}</h3>
    <div class="max-w-4xl mx-auto">
      <div class="flex flex-wrap -mx-4">
        <div class="w-full lg:w-1/2 mb-6 lg:mb-0 px-4">
          <div class="max-w-md h-full mx-auto p-10 bg-(--b-surface)">
            <div class="flex mb-10 items-center">
              @if ($elements['avatars'] && filled($data['avatars']))
              @foreach ($data['avatars'] as $item)
              @include('page-builder.partials.image', ['image' => $item['avatar'], 'class' => 'shrink-0 w-14 h-14', 'placeholderClass' => 'shrink-0 w-14 h-14 size-10 rounded-full'])
              @endforeach
              @endif
              @if ($elements['image'])
              <span class="shrink-0 inline-block w-14 h-14 -ml-6">
                @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'w-full', 'placeholderClass' => 'w-full aspect-[4/3]'])
              </span>
              @endif
            </div>
            @if ($elements['subtitle'] && filled($data['subtitle']))
            <h4 class="text-2xl font-bold text-(--b-heading) mb-3">{{ $data['subtitle'] }}</h4>
            @endif
            @if ($elements['extra_text'] && filled($data['extra_text']))
            <p class="text-(--b-text) mb-10">{{ $data['extra_text'] }}</p>
            @endif
            @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'relative group inline-block h-12 w-full sm:w-auto px-8 py-3 text-center font-bold text-(--b-background) transition duration-200 overflow-hidden'])
          </div>
        </div>
        <div class="w-full lg:w-1/2 px-4">
          <div class="max-w-md h-full mx-auto p-10 bg-(--b-surface)">
            @if ($elements['images'] && filled($data['images']))
            <div class="flex mb-10 items-center">
              @foreach ($data['images'] as $item)
              @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'w-14 h-14 mr-2', 'placeholderClass' => 'w-14 h-14 mr-2'])
              @endforeach
              </div>
            @endif
            @if ($elements['note'] && filled($data['note']))
            <h4 class="text-2xl font-bold text-(--b-heading) mb-3">{{ $data['note'] }}</h4>
            @endif
            @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
            <p class="text-(--b-text) mb-10">{{ $data['extra_text_2'] }}</p>
            @endif
            @if ($elements['secondary_button'])
            @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary inline-flex items-center justify-center h-13 w-full sm:w-auto px-8 py-3 text-center font-bold border-2'])
            @endif
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
