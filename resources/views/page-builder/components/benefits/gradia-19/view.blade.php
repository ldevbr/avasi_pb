<div class="relative overflow-hidden overflow-x-clip">
  <div class="pb-container">
    @if ($elements['badge'] && filled($data['badge']))
    <p class="pb-eyebrow mb-6 text-(--b-text) text-center">{{ $data['badge'] }}</p>
    @endif
    <h2 class="pb-title mb-20 max-w-xl mx-auto text-center text-(--b-heading)">{{ $data['title'] }}</h2>
    <div class="flex flex-wrap -m-4">
      @foreach ($data['benefits'] as $item)
      <div class="w-full md:w-1/3 p-4">
        <div class="pb-card h-full p-9 bg-(--b-surface)">
          <h3 class="pb-heading text-(--b-heading)">{{ $item['title'] }}</h3>
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
