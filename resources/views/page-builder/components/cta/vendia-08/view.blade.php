<div class="overflow-x-clip">
  <div class="pb-container">
    <h3 class="pb-title text-center text-(--b-heading) mb-16">{{ $data['title'] }}</h3>
    <div class="max-w-4xl mx-auto">
      <div class="flex flex-wrap -mx-4">
        <div class="w-full lg:w-1/2 mb-6 lg:mb-0 px-4">
          <div class="max-w-md h-full mx-auto p-10 bg-(--b-surface)">
            <div class="flex mb-10 items-center overflow-x-auto snap-x snap-mandatory [scrollbar-width:thin]">
              @if ($elements['avatars'] && filled($data['avatars']))
              @foreach ($data['avatars'] as $item)
              @include('page-builder.partials.image', ['image' => $item['avatar'], 'role' => 'avatar', 'frame' => 'shrink-0 w-14 h-14'])
              @endforeach
              @endif
              @if ($elements['image'])
              <span class="shrink-0 inline-block w-14 h-14 -ml-6 snap-start">
                @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'w-full aspect-[4/3] max-h-[40rem]'])
              </span>
              @endif
            </div>
            @if ($elements['subtitle'] && filled($data['subtitle']))
            <h4 class="pb-lead text-(--b-heading) mb-3">{{ $data['subtitle'] }}</h4>
            @endif
            @if ($elements['extra_text'] && filled($data['extra_text']))
            <p class="text-(--b-text) mb-10">{{ $data['extra_text'] }}</p>
            @endif
            @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-link relative group inline-block h-12 w-full sm:w-auto px-8 py-3 text-center transition duration-200 overflow-hidden'])
          </div>
        </div>
        <div class="w-full lg:w-1/2 px-4">
          <div class="max-w-md h-full mx-auto p-10 bg-(--b-surface)">
            @if ($elements['images'] && filled($data['images']))
            <div class="flex mb-10 items-center">
              @foreach ($data['images'] as $item)
              @include('page-builder.partials.image', ['image' => $item['image'], 'role' => 'photo', 'frame' => 'w-14 h-14 mr-2'])
              @endforeach
              </div>
            @endif
            @if ($elements['note'] && filled($data['note']))
            <h4 class="text-(--b-heading) mb-3">{{ $data['note'] }}</h4>
            @endif
            @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
            <p class="text-(--b-text) mb-10">{{ $data['extra_text_2'] }}</p>
            @endif
            @if ($elements['secondary_button'])
            @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary w-full sm:w-auto'])
            @endif
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
