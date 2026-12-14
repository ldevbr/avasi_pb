<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="max-w-2xs mx-auto sm:max-w-none">
      <div class="flex flex-wrap -mx-4">
        <div class="w-full lg:w-1/3 px-4 mb-20 lg:mb-0">
          <h1 class="pb-title text-(--b-heading)">{{ $data['title'] }}</h1>
        </div>
        <div class="w-full lg:w-2/3 px-4 lg:pl-20">
          <div class="flex flex-wrap -mx-4 -mb-17">
            @if ($elements['items'] && filled($data['items']))
            @foreach ($data['items'] as $item)
            <div class="w-full sm:w-1/2 px-4 mb-17">
              <div class="w-64">
                <div class="relative mb-8">
                  <h4 class="pb-heading relative z-10 text-(--b-heading)">{{ $loop->iteration }}</h4>
                </div>
                <p>{{ $item['text'] }}</p>
              </div>
            </div>
            @endforeach
            @endif
            @if ($elements['stats'] && filled($data['stats']))
            @foreach ($data['stats'] as $item)
            <div class="w-full sm:w-1/2 px-4 mb-17">
              <div class="w-64">
                <div class="relative mb-8">
                  <h4 class="pb-stat relative z-10 text-(--b-heading)">{{ $item['value'] }}</h4>
                </div>
                <p>{{ $item['label'] }}</p>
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
