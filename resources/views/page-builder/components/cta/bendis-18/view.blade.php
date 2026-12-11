<div class="relative overflow-x-clip">
  <div class="relative container px-4 mx-auto">
    <div class="max-w-4xl mx-auto mb-14 text-center">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="text-(--b-accent) font-semibold uppercase tracking-widest">{{ $data['badge'] }}</span>
      @endif
      <h2 class="mt-8 mb-6 text-4xl lg:text-5xl font-bold text-(--b-accent)">{{ $data['title'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="max-w-3xl mx-auto text-lg text-(--b-text)">{{ $data['subtitle'] }}</p>
      @endif
    </div>
    @if ($elements['image'])
    <div class="max-w-4xl mx-auto">
      @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'w-full', 'placeholderClass' => 'w-full aspect-[4/3]'])
    </div>
    @endif
  </div>
</div>
