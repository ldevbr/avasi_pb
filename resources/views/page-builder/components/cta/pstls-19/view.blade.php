<div class="relative overflow-hidden overflow-x-clip">
  <div class="pb-container relative z-10">
    <div class="max-w-md lg:max-w-2xl mx-auto mb-10 text-center">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="pb-eyebrow text-(--b-text)">{{ $data['badge'] }}</span>
      @endif
      <h1 class="pb-title mt-2 mb-6 text-(--b-heading)">{{ $data['title'] }} <span class="text-(--b-accent)">{{ $data['title_highlight'] }}</span> {{ $data['title_end'] }}</h1>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="pb-lead text-(--b-heading)">{{ $data['subtitle'] }}</p>
      @endif
    </div>
    <div class="max-w-md lg:max-w-3xl xl:max-w-4xl mx-auto relative">
      @if ($elements['image'])
      @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'block w-full aspect-[4/3] max-h-[40rem]'])
      @endif
      <div>@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary absolute top-1/2 left-1/2 transform -translate-y-1/2 -translate-x-1/2 w-20 lg:w-40'])</div>
    </div>
  </div>
</div>
