<div class="overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <h2 class="font-heading mb-20 max-w-lg text-6xl text-(--b-heading) tracking-tighter leading-tight">{{ $data['title'] }}</h2>
    @if ($elements['stats'] && filled($data['stats']))
    <div class="flex flex-wrap -m-10">
      @foreach ($data['stats'] as $item)
      <div class="w-full md:w-1/2 lg:w-1/4 p-10">
        <div class="inline-block">
          <h3 class="font-heading mb-3 inline-block text-6xl md:text-7xl text-(--b-heading) tracking-tighter">{{ $item['value'] }}</h3>
          <p class="text-(--b-text) tracking-tight">{{ $item['label'] }}</p>
        </div>
      </div>
      @endforeach
      </div>
    @endif
  </div>
</div>
