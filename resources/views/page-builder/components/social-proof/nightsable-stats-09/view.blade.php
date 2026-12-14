<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="mb-20 text-center">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="pb-eyebrow inline-block mb-4 text-(--b-accent)">{{ $data['badge'] }}</span>
      @endif
      <h2 class="pb-title mb-8 text-(--b-heading) mx-auto">{{ $data['title'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="pb-lead text-(--b-text) md:max-w-md mx-auto">{{ $data['subtitle'] }}</p>
      @endif
    </div>
    <div class="flex flex-wrap -m-8">
      <div class="w-full md:w-1/2 p-8">
        @if ($elements['extra_text'] && filled($data['extra_text']))
        <h3 class="mb-8 text-(--b-accent)">{{ $data['extra_text'] }}</h3>
        @endif
        @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
        <p class="mb-16 lg:mb-32 text-(--b-heading)">{{ $data['extra_text_2'] }}</p>
        @endif
        @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn'])
      </div>
      <div class="w-full md:w-1/2 p-8">
        <div class="flex flex-wrap -m-6">
          @if ($elements['stats'] && filled($data['stats']))
          @foreach ($data['stats'] as $item)
          <div class="w-full p-6">
            <div class="md:max-w-md">
              <h3 class="pb-stat mb-8 text-(--b-accent)">{{ $item['value'] }}</h3>
              <p class="pb-12 text-(--b-heading)">{{ $item['label'] }}</p>
              <div class="h-px w-1/3 bg-(--b-background)"></div>
            </div>
          </div>
          @endforeach
          @endif
          <div class="w-full p-6">
            <div class="md:max-w-md">
              @if ($elements['note'] && filled($data['note']))
              <h3 class="mb-8 text-(--b-accent)">{{ $data['note'] }}</h3>
              @endif
              @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
              <p class="text-(--b-heading)">{{ $data['extra_text_3'] }}</p>
              @endif
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
