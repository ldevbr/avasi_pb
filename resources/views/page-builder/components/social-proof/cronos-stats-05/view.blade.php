  @if ($elements['stats'] && filled($data['stats']))
  <div class="overflow-x-clip">
    <div class="pb-container">
        <div class="flex flex-wrap items-center -m-4">
            @foreach ($data['stats'] as $item)
            <div class="w-full md:w-1/2 lg:w-1/4 p-4 mb-6 lg:mb-0">
                <div class="text-center">
                    <h2 class="pb-stat text-(--b-accent) mb-4">{{ $item['value'] }}</h2>
                    <p class="text-(--b-text)">{{ $item['label'] }}</p>
                </div>
            </div>
            @endforeach
            </div>
    </div>
</div>
  @endif
