<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="text-center">
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <span class="pb-lead inline-block py-px px-2 mb-4 text-(--b-accent) bg-(--b-accent)/10 uppercase rounded-full">{{ $data['subtitle'] }}</span>
      @endif
      @if ($elements['extra_text'] && filled($data['extra_text']))
      <h3 class="mb-4 text-(--b-heading)">{{ $data['extra_text'] }}</h3>
      @endif
      @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
      <p class="mb-16 xl:mb-24 mx-auto text-(--b-text) max-w-4xl">{{ $data['extra_text_2'] }}</p>
      @endif
      @if ($elements['stats'] && filled($data['stats']))
      <div class="flex flex-wrap justify-center -mx-4">
        @foreach ($data['stats'] as $item)
        <div class="w-full md:w-1/3 lg:w-1/4 px-4 mb-8 lg:mb-0">
          <h2 class="pb-stat mb-2 text-(--b-heading)">{{ $item['value'] }}</h2>
          <p class="text-(--b-text)">{{ $item['label'] }}</p>
        </div>
        @endforeach
        </div>
      @endif
    </div>
  </div>
</div>
