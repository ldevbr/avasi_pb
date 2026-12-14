<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="text-center">
      <h3 class="pb-title text-(--b-heading) mb-20">{{ $data['title'] }}</h3>
      @if ($elements['stats'] && filled($data['stats']))
      <div class="flex flex-wrap -mx-4 -mb-12">
        @foreach ($data['stats'] as $item)
        <div class="w-full sm:w-1/2 lg:w-1/4 px-4 mb-12">
          <div>
            <span class="pb-stat block mb-4 text-transparent bg-clip-text bg-linear-to-b from-(--b-accent) via-(--b-accent) to-(--b-accent)">{{ $item['value'] }}</span>
            <span class="text-(--b-heading)">{{ $item['label'] }}</span>
          </div>
        </div>
        @endforeach
        </div>
      @endif
    </div>
  </div>
</div>
