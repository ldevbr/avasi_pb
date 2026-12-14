<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="mb-20 text-center">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="pb-eyebrow inline-block mb-4 text-(--b-accent)">{{ $data['badge'] }}</span>
      @endif
      <h2 class="pb-title mb-8 text-(--b-heading) mx-auto">{{ $data['title'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="pb-lead text-(--b-text) md:max-w-md mx-auto">{{ $data['subtitle'] }}</p>
      @endif
    </div>
    @if ($elements['stats'] && filled($data['stats']))
    <div class="flex flex-wrap divide-x divide-solid divide-(--b-text)/20 -m-8">
      @foreach ($data['stats'] as $item)
      <div class="w-full md:w-1/2 p-8">
        <div class="text-center">
          <h3 class="pb-stat mb-8 text-(--b-accent)">{{ $item['value'] }}</h3>
          <p class="mb-6 text-(--b-heading) w-56 mx-auto">{{ $item['label'] }}</p>
          <p class="text-sm text-(--b-heading)">{{ $item['extra_text'] }}</p>
        </div>
      </div>
      @endforeach
      </div>
    @endif
  </div>
</div>
