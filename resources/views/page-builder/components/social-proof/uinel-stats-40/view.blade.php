<div class="font-medium rounded-b-full overflow-x-clip">
  <div class="pb-container">
    <div class="mb-20 xl:mb-28 text-center">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="pb-eyebrow block mb-9 text-(--b-text)">{{ $data['badge'] }}</span>
      @endif
      <h2 class="pb-title text-(--b-heading)">{{ $data['title'] }}</h2>
    </div>
    @if ($elements['items'] && filled($data['items']))
    <div class="pb-container grid md:grid-cols-3 justify-center gap-16 lg:gap-8">
      @foreach ($data['items'] as $item)
      <div class="relative text-center">
        <div class="mx-auto p-3 2xl:p-9 mb-6 xl:mb-12 bg-(--b-background) max-w-max rounded-full">
        </div>
        <h3 class="mx-auto w-36 text-(--b-heading)">{{ $item['text'] }}</h3>
      </div>
      @endforeach
      </div>
    @endif
  </div>
</div>
