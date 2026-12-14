  @if ($elements['stats'] && filled($data['stats']))
  <div class="overflow-x-clip">
  <div class="border-t border-b border-(--b-accent)/30">
    <div class="pb-container">
      <div class="flex flex-wrap -mx-4">
        @foreach ($data['stats'] as $item)
        <div class="w-full lg:w-1/3 p-4">
          <div class="lg:pr-12 pb-6 lg:pb-0 border-b lg:border-b-0 lg:border-r border-(--b-accent)/30">
            <h2 class="pb-stat text-(--b-accent) text-center mb-2">{{ $item['value'] }}</h2>
            <p class="text-(--b-accent) text-center">{{ $item['label'] }}</p>
          </div>
        </div>
        @endforeach
        </div>
    </div>
  </div>
</div>
  @endif
