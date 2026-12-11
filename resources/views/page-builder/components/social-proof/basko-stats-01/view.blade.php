<div class="overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap lg:items-center -m-8">
      @if ($elements['image'])
      <div class="w-full md:w-1/2 p-8">
        @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'mx-auto rounded-lg transform hover:-translate-y-1 transition duration-500 w-full', 'placeholderClass' => 'mx-auto rounded-lg transform hover:-translate-y-1 transition duration-500 w-full aspect-[4/3]'])
      </div>
      @endif
      <div class="w-full md:w-1/2 p-8">
        <div class="md:max-w-md">
          <h2 class="font-heading mb-24 text-6xl text-(--b-heading) tracking-tighter leading-tight">{{ $data['title'] }}</h2>
          @if ($elements['stats'] && filled($data['stats']))
          @foreach ($data['stats'] as $item)
          <div class="mb-8">
            <h3 class="font-heading mb-3 inline-block text-6xl md:text-7xl tracking-tighter text-(--b-heading)">{{ $item['value'] }}</h3>
            <p class="text-xl text-(--b-heading) tracking-tight">{{ $item['label'] }}</p>
          </div>
          @endforeach
          @endif
          </div>
      </div>
    </div>
  </div>
</div>
