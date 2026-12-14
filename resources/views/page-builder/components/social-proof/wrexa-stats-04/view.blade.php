  @if ($elements['stats'] && filled($data['stats']))
  <div class="relative overflow-hidden overflow-x-clip">
  <div>
    <div class="pb-container">
      <div class="flex flex-wrap -mx-4">
        @foreach ($data['stats'] as $item)
        <div class="w-full xl:w-1/3 px-4 mb-16 xl:mb-0">
          <div class="max-w-sm mx-auto px-12 py-24 bg-(--b-background)">
            <div class="sm:flex items-end mb-8">
              <h3 class="pb-stat -mb-2 text-(--b-heading)">{{ $item['value'] }}</h3>
            </div>
            <h5 class="mb-12 text-(--b-heading)">{{ $item['label'] }}</h5>
            <p class="text-(--b-heading)">{{ $item['extra_text'] }}</p>
          </div>
        </div>
        @endforeach
        </div>
    </div>
  </div>
</div>
  @endif
