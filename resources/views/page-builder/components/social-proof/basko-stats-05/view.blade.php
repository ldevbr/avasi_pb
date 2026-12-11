<div class="overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <h2 class="mb-10 text-3xl font-semibold text-(--b-heading)">{{ $data['title'] }}</h2>
    @if ($elements['stats'] && filled($data['stats']))
    <div class="flex flex-wrap -m-12">
      @foreach ($data['stats'] as $item)
      <div class="w-full md:w-1/2 lg:w-1/4 p-12">
        <div class="inline-block">
          <h3 class="font-heading mb-3 inline-block text-6xl text-(--b-accent) tracking-tighter">{{ $item['value'] }}</h3>
          <p class="font-medium tracking-tight">{{ $item['label'] }}</p>
        </div>
      </div>
      @endforeach
      </div>
    @endif
  </div>
</div>
