<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    @if ($elements['badge'] && filled($data['badge']))
    <span class="pb-eyebrow inline-block mb-5 text-(--b-accent)">{{ $data['badge'] }}</span>
    @endif
    <h2 class="pb-title mb-12 text-(--b-heading)">{{ $data['title'] }}</h2>
    <div class="flex flex-wrap -m-4">
      @foreach ($data['benefits'] as $item)
      <div class="w-full md:w-1/2 p-4">
        <div class="pb-card p-8 md:p-16 text-center h-full bg-(--b-background) border border-(--b-text)/20">
          @include('page-builder.partials.image', ['image' => $item['image'], 'role' => 'photo', 'frame' => 'mb-8 mx-auto w-full aspect-[4/3] max-h-[40rem]'])
          <h3 class="pb-heading mb-7 text-(--b-heading)">{{ $item['title'] }}</h3>
          <p>{{ $item['text'] }}</p>
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
