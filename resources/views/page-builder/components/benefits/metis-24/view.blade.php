<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="max-w-lg mx-auto mb-16 text-center">
      <h2 class="mb-4 text-4xl font-bold font-heading text-(--b-heading)">{{ $data['title'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="text-(--b-text) leading-loose">{{ $data['subtitle'] }}</p>
      @endif
    </div>
    <div class="flex flex-wrap -mx-3">
      @foreach ($data['benefits'] as $item)
      <div class="w-1/2 lg:w-1/4 px-3 mb-20">
        @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'w-16 h-16 sm:w-20 sm:h-20 mx-auto mb-4', 'placeholderClass' => 'w-16 h-16 sm:w-20 sm:h-20 mx-auto mb-4'])
        <h3 class="sm:text-2xl font-bold font-heading text-center text-(--b-heading)">{{ $item['title'] }}</h3>
      </div>
      @endforeach
      </div>
  </div>
</div>
