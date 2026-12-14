<div class="relative overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="max-w-md mx-auto mb-20">
      <h2 class="pb-title mb-5 text-center text-(--b-heading)">{{ $data['title'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="pb-lead text-center text-(--b-text)">{{ $data['subtitle'] }}</p>
      @endif
    </div>
    @if ($elements['stats'] && filled($data['stats']))
    <div class="max-w-3xl mx-auto">
      <div class="flex flex-wrap justify-center -m-6 md:-m-16 divide-y md:divide-y-0 md:divide-x divide-(--b-text)/20">
        @foreach ($data['stats'] as $item)
        <div class="w-full md:w-1/2 p-6 md:p-16">
          <h2 class="pb-stat mb-3 text-center text-transparent bg-clip-text text-(--b-heading)">{{ $item['value'] }}</h2>
          <h3 class="mb-3 text-center text-(--b-heading)">{{ $item['label'] }}</h3>
          <p class="text-center text-(--b-text)">{{ $item['extra_text'] }}</p>
        </div>
        @endforeach
        </div>
    </div>
    @endif
  </div>
</div>
