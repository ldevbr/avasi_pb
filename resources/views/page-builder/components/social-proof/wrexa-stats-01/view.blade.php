  @if ($elements['stats'] && filled($data['stats']))
  <div class="relative overflow-hidden overflow-x-clip">
  <div>
    <div class="pb-container">
      <div class="flex flex-wrap justify-center -mx-4">
        @foreach ($data['stats'] as $item)
        <div class="w-full lg:w-1/3 px-4 mb-16 lg:mb-0">
          <div class="max-w-xs px-12 mx-auto">
            <h3 class="pb-stat text-(--b-heading) mb-2">{{ $item['value'] }}</h3>
            <h5 class="text-(--b-heading) mb-10">{{ $item['label'] }}</h5>
            <p class="text-(--b-heading)/70">{{ $item['extra_text'] }}</p>
          </div>
        </div>
        @endforeach
        </div>
    </div>
  </div>
</div>
  @endif
