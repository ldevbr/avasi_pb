<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="text-center">
      <h3 class="font-heading tracking-tight text-4xl md:text-5xl font-bold text-(--b-heading) mb-20">{{ $data['title'] }}</h3>
      @if ($elements['stats'] && filled($data['stats']))
      <div class="flex flex-wrap -mx-4 -mb-12">
        @foreach ($data['stats'] as $item)
        <div class="w-full sm:w-1/2 lg:w-1/4 px-4 mb-12">
          <div>
            <span class="block mb-4 text-5xl text-transparent bg-clip-text bg-linear-to-b font-bold from-(--b-accent) via-(--b-accent) to-(--b-accent)">{{ $item['value'] }}</span>
            <span class="text-lg text-(--b-heading)">{{ $item['label'] }}</span>
          </div>
        </div>
        @endforeach
        </div>
      @endif
    </div>
  </div>
</div>
