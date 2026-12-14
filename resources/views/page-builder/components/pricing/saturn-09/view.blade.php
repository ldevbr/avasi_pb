<div class="relative overflow-hidden overflow-x-clip">
  <div class="pb-container relative">
    <div class="pb-container max-w-2xl mb-20 text-center">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="pb-eyebrow inline-block py-1 px-3 mb-4 bg-(--b-accent)/10 text-(--b-accent) rounded-full">{{ $data['badge'] }}</span>
      @endif
      <h1 class="pb-title text-(--b-heading) mb-6">{{ $data['title'] }}</h1>
      <div class="flex items-center justify-center">
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <span class="pb-lead text-(--b-heading)">{{ $data['subtitle'] }}</span>
        @endif
        <div class="relative inline-flex mx-3 p-1 w-12 h-7 items-center justify-end bg-(--b-surface) rounded-full">
        </div>
        @if ($elements['extra_text'] && filled($data['extra_text']))
        <span class="text-sm text-(--b-heading)">{{ $data['extra_text'] }}</span>
        @endif
      </div>
    </div>
    <div class="max-w-4xl mx-auto">
      <div class="pb-card max-w-md md:max-w-none mx-auto p-12 mb-6 bg-(--b-background) shadow-lg">
        <div class="md:flex items-center justify-between">
          <div class="max-w-xs mx-auto md:mx-0 mb-10 md:mb-0">
            @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
            <h5 class="mb-4 text-(--b-heading)">{{ $data['extra_text_2'] }}</h5>
            @endif
            @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
            <p class="text-(--b-text)">{{ $data['extra_text_3'] }}</p>
            @endif
          </div>
          <div class="text-center">
            @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn relative group overflow-hidden'])
          </div>
        </div>
      </div>
      @foreach ($data['plans'] as $item)
      <div class="pb-card max-w-md md:max-w-none mx-auto px-12 py-8 mb-6 bg-(--b-background) shadow-lg">
        <div class="md:flex items-center justify-between">
          <div class="max-w-xs mx-auto md:mx-0 mb-10 md:mb-0">
            <h5 class="pb-heading mb-4 text-(--b-heading)">{{ $item['name'] }}</h5>
            <p class="text-(--b-text)">{{ $item['text'] }}</p>
          </div>
          <div class="text-center">
            <span class="pb-price block text-(--b-heading) mb-4">{{ $item['price'] }}</span>
            <span class="block text-(--b-heading) mb-4">{{ $item['extra_text'] }}</span>
            @include('page-builder.partials.button', ['button' => $item['button'], 'class' => 'pb-btn-secondary'])
          </div>
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
