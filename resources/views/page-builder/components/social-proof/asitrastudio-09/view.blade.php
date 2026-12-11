<div class="relative overflow-x-clip">
  @if ($elements['background'] && ($backgroundUrl = $pb->image($data['background'])))
  <img src="{{ $backgroundUrl }}" alt="" class="absolute top-0 left-0 w-full h-full object-cover" aria-hidden="true">
  <div class="absolute inset-0 bg-(--b-background)/60" aria-hidden="true"></div>
  @endif
  <div class="relative container mx-auto px-4">
    <div class="max-w-xl mx-auto text-center">
      <h2 class="font-heading text-6xl sm:text-7xl md:text-8xl tracking-tighter text-(--b-heading) mb-6">{{ $data['title'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="max-w-md mx-auto text-(--b-heading) mb-12">{{ $data['subtitle'] }}</p>
      @endif
      <div class="flex flex-col sm:flex-row -mb-5 items-center justify-center">
        @foreach ($data['logos'] as $item)
        @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => 'block mb-5 sm:mr-10', 'placeholderClass' => 'block mb-5 sm:mr-10 h-8 w-28'])
        @endforeach
        </div>
    </div>
  </div>
</div>
