<div class="relative overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap -m-8">
      <div class="w-full md:w-1/2 lg:w-1/4 p-8">
        <h2 class="text-5xl font-bold font-heading tracking-px-n leading-tight text-(--b-heading)">{{ $data['title'] }}</h2>
      </div>
      @if ($elements['stats'] && filled($data['stats']))
      @foreach ($data['stats'] as $item)
      <div class="w-full md:w-1/2 lg:w-1/4 p-8">
        <div class="md:w-56">
          <h2 class="mb-3 text-6xl md:text-7xl font-bold font-heading tracking-px-n leading-tight text-(--b-heading)">{{ $item['value'] }}</h2>
          <p class="text-lg text-(--b-text) font-medium leading-normal">{{ $item['label'] }}</p>
        </div>
      </div>
      @endforeach
      @endif
      </div>
  </div>
</div>
