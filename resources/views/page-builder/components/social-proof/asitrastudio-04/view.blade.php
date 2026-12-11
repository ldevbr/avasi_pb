<div class="overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="max-w-xl mx-auto text-center">
      <div class="flex items-center justify-center mb-10">
        @foreach ($data['logos'] as $item)
        <div class="mr-6">
          <div class="inline-flex p-2 w-16 h-16 sm:w-18 sm:h-18 items-center justify-center bg-(--b-background) rounded-2xl">
            @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => '', 'placeholderClass' => 'h-8 w-28'])
          </div>
        </div>
        @endforeach
        </div>
      <h2 class="font-heading text-6xl sm:text-8xl tracking-tighter mb-6 text-(--b-heading)">{{ $data['title'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="max-w-md mx-auto text-(--b-text)">{{ $data['subtitle'] }}</p>
      @endif
    </div>
  </div>
</div>
