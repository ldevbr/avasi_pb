<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="max-w-7xl mx-auto">
      <div class="flex flex-wrap -mx-4">
        <div class="w-full lg:w-1/2 px-4 mb-16 lg:mb-0">
          <div class="max-w-lg mx-auto lg:mx-0">
            @if ($elements['badge'] && filled($data['badge']))
            <span class="inline-block py-1 px-3 mb-5 text-xs font-semibold text-(--b-accent) bg-(--b-accent)/10 rounded-full">{{ $data['badge'] }}</span>
            @endif
            <h1 class="font-heading text-5xl sm:text-6xl md:text-7xl font-bold mb-5 text-(--b-heading)">{{ $data['title'] }}</h1>
            @if ($elements['subtitle'] && filled($data['subtitle']))
            <p class="max-w-md text-xl text-(--b-text) font-semibold">{{ $data['subtitle'] }}</p>
            @endif
          </div>
        </div>
        @if ($elements['stats'] && filled($data['stats']))
        <div class="w-full lg:w-1/2 px-4">
          <div class="flex flex-col max-w-lg mx-auto lg:mr-0">
            @foreach ($data['stats'] as $item)
            <div class="w-full sm:w-80 mb-4 py-7 px-7 bg-(--b-background) rounded-4xl shadow-lg">
              <div class="flex items-center">
                @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'block mr-6 w-full', 'placeholderClass' => 'block mr-6 w-full aspect-[4/3]'])
                <div>
                  <span class="block text-3xl font-bold leading-none">{{ $item['value'] }}</span>
                  <span class="text-sm text-(--b-text)">{{ $item['label'] }}</span>
                </div>
              </div>
            </div>
            @endforeach
            </div>
        </div>
        @endif
      </div>
    </div>
  </div>
</div>
