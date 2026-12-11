<div class="overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="mb-14 max-w-xl mx-auto text-center">
      <h2 class="font-heading mb-4 text-6xl tracking-tighter text-(--b-heading)">{{ $data['title'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="text-xl tracking-tight">{{ $data['subtitle'] }}</p>
      @endif
    </div>
    <div class="flex flex-wrap -m-8">
      @foreach ($data['benefits'] as $item)
      <div class="w-full md:w-1/3 p-8">
        <div class="w-64 mx-auto text-center">
          @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'mx-auto mb-7 w-full', 'placeholderClass' => 'mx-auto mb-7 w-full aspect-[4/3]'])
          <p class="text-xl font-medium tracking-tight">{{ $item['title'] }}</p>
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
