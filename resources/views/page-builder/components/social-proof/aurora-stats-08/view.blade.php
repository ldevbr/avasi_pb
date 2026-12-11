<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="px-8 md:px-10 lg:px-18 rounded-xl">
      <div class="text-center mb-20">
        <h3 class="font-heading tracking-tight text-4xl md:text-5xl font-bold text-(--b-heading)">{{ $data['title'] }}</h3>
      </div>
      @if ($elements['stats'] && filled($data['stats']))
      <div class="flex flex-wrap -mx-4 -mb-10">
        @foreach ($data['stats'] as $item)
        <div class="w-full md:w-1/3 px-4 mb-10">
          <div class="p-6 text-center border-2 border-(--b-background)/20 bg-(--b-heading)/10 rounded-xl">
            <span class="block mb-4 text-4xl font-bold text-(--b-background)/50">{{ $item['value'] }}</span>
            <span class="text-lg text-(--b-background)/70">{{ $item['label'] }}</span>
          </div>
        </div>
        @endforeach
        </div>
      @endif
    </div>
  </div>
</div>
