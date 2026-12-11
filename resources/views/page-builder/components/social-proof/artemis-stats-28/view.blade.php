<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="shadow-sm rounded-sm overflow-hidden">
      <div class="bg-(--b-accent)">
        <h3 class="p-6 text-xl font-bold text-(--b-button-text)">{{ $data['title'] }}</h3>
        <div class="chart"></div>
      </div>
      @if ($elements['items'] && filled($data['items']))
      <div class="flex flex-wrap -m-3 px-6 py-10 bg-(--b-heading) text-(--b-background)">
        @foreach ($data['items'] as $item)
        <div class="w-1/2 p-3">
          <div class="py-4 px-6 border rounded-sm">
            <p class="text-xs text-(--b-background)">{{ $item['title'] }}</p>
            <h3 class="text-3xl font-bold text-(--b-heading)">{{ $item['text'] }}</h3>
          </div>
        </div>
        @endforeach
        </div>
      @endif
    </div>
  </div>
</div>
