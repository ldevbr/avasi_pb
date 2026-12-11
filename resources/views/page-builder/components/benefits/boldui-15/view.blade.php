<div class="overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="max-w-md mx-auto mb-20 text-center">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="text-lg font-semibold text-(--b-accent)">{{ $data['badge'] }}</span>
      @endif
      <h2 class="mt-6 mb-6 text-2xl text-(--b-heading) uppercase font-heading">{{ $data['title'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="text-lg text-(--b-text)">{{ $data['subtitle'] }}</p>
      @endif
    </div>
    @if ($elements['images'] && filled($data['images']))
    <div class="flex flex-wrap -mx-4">
      @foreach ($data['images'] as $item)
      <div class="relative w-full md:w-1/3 px-4">
        <div class="h-52 w-52 clip-path transform rotate-45">
          @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'w-full h-full', 'placeholderClass' => 'w-full h-full'])
        </div>
      </div>
      @endforeach
      </div>
    @endif
  </div>
</div>
