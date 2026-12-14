<div class="relative overflow-hidden overflow-x-clip">
  <div class="pb-container mb-12">
    @if ($elements['badge'] && filled($data['badge']))
    <p class="pb-eyebrow mb-5 text-(--b-text) text-center">{{ $data['badge'] }}</p>
    @endif
    <h2 class="pb-title mb-20 max-w-2xl mx-auto text-center text-(--b-heading)">{{ $data['title'] }}</h2>
    <div class="flex flex-wrap -m-7">
      @foreach ($data['benefits'] as $item)
      <div class="w-full md:w-1/3 p-7">
        <div class="h-full p-0.5 transform hover:-translate-y-3 transition ease-out duration-1000">
          <div class="pb-card h-full p-8 bg-(--b-background)">@include('page-builder.partials.image', ['image' => $item['image'], 'role' => 'photo', 'frame' => 'relative -left-2 mb-12 w-full aspect-[4/3] max-h-[40rem]'])
            <h3 class="pb-heading mb-5 text-(--b-heading)">{{ $item['title'] }}</h3>
            <p class="text-(--b-text)">{{ $item['text'] }}</p>
          </div>
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
