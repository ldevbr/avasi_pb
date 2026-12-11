<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="max-w-3xl mx-auto text-center">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="text-xs text-(--b-background) uppercase">{{ $data['badge'] }}</span>
      @endif
      <h2 class="mt-2 mb-4 text-4xl lg:text-5xl font-bold font-heading text-(--b-heading)">{{ $data['title'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="mb-6 text-lg text-(--b-text) leading-loose">{{ $data['subtitle'] }}</p>
      @endif
      <div class="mb-12">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary inline-block w-full sm:w-auto px-6 py-2 text-sm font-bold leading-loose'])</div>
      @if ($elements['image'])
      @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'mx-auto object-cover rounded-lg w-full', 'placeholderClass' => 'mx-auto object-cover rounded-lg w-full aspect-[4/3]'])
      @endif
    </div>
  </div>
</div>
