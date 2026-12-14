  @if ($elements['stats'] && filled($data['stats']))
  <div class="relative overflow-hidden overflow-x-clip">
  <div class="pb-container relative">
    <div class="flex flex-wrap -mx-4 -mb-8">
      @foreach ($data['stats'] as $item)
      <div class="w-full md:w-1/2 lg:w-1/4 px-4 mb-8">
        <div class="pb-card flex items-center justify-center h-44 p-6 bg-(--b-background) border-3 border-(--b-accent) shadow-md text-center">
          <div>
            <h3 class="pb-stat mb-3 text-(--b-heading)">{{ $item['value'] }}</h3>
            <h4 class="text-(--b-heading)">{{ $item['label'] }}</h4>
          </div>
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
  @endif
