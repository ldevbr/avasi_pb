<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="shadow-sm rounded-sm overflow-hidden">
      <div class="bg-(--b-heading)/10">
        <h3 class="pb-title p-6 text-(--b-heading)">{{ $data['title'] }}</h3>
        <div class=""></div>
      </div>
      @if ($elements['items'] && filled($data['items']))
      <div class="flex flex-wrap -m-3 px-6 py-10 bg-(--b-heading) text-(--b-background)">
        @foreach ($data['items'] as $item)
        <div class="w-1/2 p-3">
          <div class="pb-card py-4 px-6 border">
            <p class="pb-heading text-(--b-background)">{{ $item['title'] }}</p>
            <h3 class="text-(--b-background)">{{ $item['text'] }}</h3>
          </div>
        </div>
        @endforeach
        </div>
      @endif
    </div>
  </div>
</div>
