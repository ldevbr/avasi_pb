  @if ($elements['stats'] && filled($data['stats']))
  <div class="relative overflow-hidden overflow-x-clip">
    <div class="relative z-50">
        <div class="pb-container">
            <div class="flex flex-wrap -m-4">
                @foreach ($data['stats'] as $item)
                <div class="w-full lg:w-1/3 p-4">
                    <h2 class="pb-stat text-center mb-6 text-(--b-heading)">{{ $item['value'] }}</h2>
                    <p class="text-center text-(--b-heading) mb-4">{{ $item['label'] }}</p>
                    <p class="text-(--b-text) text-center max-w-xs mx-auto">{{ $item['extra_text'] }}</p>
                </div>
                @endforeach
                </div>
        </div>
    </div>
</div>
  @endif
