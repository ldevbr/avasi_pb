  @if ($elements['stats'] && filled($data['stats']))
  <div class="overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-wrap -mx-4">
      @foreach ($data['stats'] as $item)
      <div class="w-full lg:w-1/3 p-4">
        <div class="pb-card bg-(--b-background) py-6 px-4">
          <h2 class="pb-stat text-(--b-accent) text-center mb-4">{{ $item['value'] }}</h2>
          <p class="text-center">{{ $item['label'] }}</p>
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
  @endif
