<div class="relative overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto relative z-10">
    <div class="max-w-md lg:max-w-2xl mx-auto mb-10 text-center">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="text-(--b-text) uppercase">{{ $data['badge'] }}</span>
      @endif
      <h1 class="text-4xl md:text-5xl lg:text-6xl font-heading mt-2 mb-6 text-(--b-heading)">{{ $data['title'] }} <span class="text-(--b-accent)">{{ $data['title_highlight'] }}</span> {{ $data['title_end'] }}</h1>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="leading-8 text-(--b-heading)">{{ $data['subtitle'] }}</p>
      @endif
    </div>
    <div class="max-w-md lg:max-w-3xl xl:max-w-4xl mx-auto relative">
      @if ($elements['image'])
      @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'block w-full', 'placeholderClass' => 'block w-full aspect-[4/3]'])
      @endif
      <div>@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary absolute top-1/2 left-1/2 transform -translate-y-1/2 -translate-x-1/2 inline-flex items-center justify-center w-20 lg:w-40 h-20 lg:h-40 text-center font-heading text-md lg:text-2xl font-bold'])</div>
    </div>
  </div>
</div>
