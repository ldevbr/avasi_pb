<div class="relative overflow-hidden overflow-x-clip">
  <div class="relative container mx-auto px-4">
    @if ($elements['image'])
    @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'hidden md:block absolute top-0 right-0 z-10 -mr-20 mt-20 lg:mt-0 w-28 lg:w-auto', 'placeholderClass' => 'hidden md:block absolute top-0 right-0 z-10 -mr-20 mt-20 lg:mt-0 w-28 lg:w-auto aspect-[4/3]'])
    @endif
    <div class="relative">
      <div class="max-w-4xl mx-auto text-center mb-20">
        <h2 class="font-heading text-4xl sm:text-5xl sm:text-6xl md:text-7xl font-medium text-(--b-heading) tracking-tight mb-3">{{ $data['title'] }}</h2>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="max-w-md mx-auto text-lg text-(--b-text)">{{ $data['subtitle'] }}</p>
        @endif
      </div>
      <div class="flex flex-wrap -mx-4">
        @foreach ($data['logos'] as $item)
        <div class="w-full sm:w-1/5 px-4 mb-10 sm:mb-0">
          @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => 'block mx-auto', 'placeholderClass' => 'block mx-auto h-8 w-28'])
        </div>
        @endforeach
        </div>
    </div>
  </div>
</div>
