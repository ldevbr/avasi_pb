<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="max-w-2xs mx-auto sm:max-w-none">
      <div class="flex flex-wrap -mx-4">
        <div class="w-full lg:w-1/3 px-4 mb-20 lg:mb-0">
          <h1 class="text-5xl sm:text-7xl font-heading font-semibold text-(--b-heading)">{{ $data['title'] }}</h1>
        </div>
        <div class="w-full lg:w-2/3 px-4 lg:pl-20">
          <div class="flex flex-wrap -mx-4 -mb-17">
            @if ($elements['stats'] && filled($data['stats']))
            @foreach ($data['stats'] as $item)
            <div class="w-full sm:w-1/2 px-4 mb-17">
              <div class="w-64">
                <div class="relative mb-8">
                  <h4 class="relative z-10 text-7xl md:text-9xl font-heading font-medium text-(--b-heading)">{{ $item['value'] }}</h4>
                </div>
                <p class="text-xl">{{ $item['label'] }}</p>
              </div>
            </div>
            @endforeach
            @endif
            @if ($elements['stats_2'] && filled($data['stats_2']))
            @foreach ($data['stats_2'] as $item)
            <div class="w-full sm:w-1/2 px-4 mb-17">
              <div class="w-64">
                <div class="relative mb-8">
                  <h4 class="relative z-10 font-heading font-medium text-(--b-heading)">{{ $item['title'] }}</h4>
                </div>
                <p class="text-xl">{{ $item['text'] }}</p>
              </div>
            </div>
            @endforeach
            @endif
            </div>
        </div>
      </div>
    </div>
  </div>
</div>
