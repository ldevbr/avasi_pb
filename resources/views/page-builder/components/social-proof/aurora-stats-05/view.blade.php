<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="text-center mb-20">
      <h3 class="font-heading tracking-tight text-4xl md:text-5xl font-bold text-(--b-heading)">{{ $data['title'] }}</h3>
    </div>
    @if ($elements['items'] && filled($data['items']))
    <div class="flex flex-wrap -mx-4">
      @foreach ($data['items'] as $item)
      <div class="w-full sm:w-1/2 md:w-1/3 px-4 mb-10">
        <div class="max-w-xs mx-auto text-center">
          <span class="block mb-4 text-4xl font-bold text-(--b-heading)">{{ $item['title'] }}</span>
          <span class="text-lg text-(--b-heading)">{{ $item['text'] }}</span>
        </div>
      </div>
      @endforeach
      </div>
    @endif
  </div>
</div>
