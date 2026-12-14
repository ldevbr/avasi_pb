<div class="relative overflow-hidden overflow-x-clip">
  <div class="pb-container relative z-10">
    <div class="mb-24 border-b border-(--b-text)/10">
      <h2 class="pb-title pb-24 text-(--b-heading) md:max-w-3xl">{{ $data['title'] }}</h2>
    </div>
    @if ($elements['items'] && filled($data['items']))
    <div class="flex flex-wrap -m-8">
      @foreach ($data['items'] as $item)
      <div class="w-full md:w-1/3 p-8">
        <p class="pb-heading mb-6 text-(--b-heading)">{{ $item['title'] }}</p>
        <h3 class="mb-4 text-(--b-heading)">{{ $item['text'] }}</h3>
        <p class="text-(--b-heading) md:w-56">{{ $item['extra_text'] }}</p>
      </div>
      @endforeach
      </div>
    @endif
  </div>
</div>
