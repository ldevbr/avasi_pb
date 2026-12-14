<div class="font-medium rounded-b-full overflow-x-clip">
  <div class="pb-container">
    @if ($elements['badge'] && filled($data['badge']))
    <span class="pb-eyebrow mb-9 block text-center text-(--b-text)">{{ $data['badge'] }}</span>
    @endif
    <h2 class="pb-title mb-28 2xl:mb-24 text-center text-(--b-heading)">{{ $data['title'] }}</h2>
    <div class="mb-24 grid md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-2">
      @foreach ($data['benefits'] as $item)
      <div class="pb-card py-20 px-10 bg-(--b-background) text-center md:text-left">
        <h3 class="pb-heading mb-2 text-(--b-heading)">{{ $item['title'] }}</h3>
        <p class="text-(--b-text)">{{ $item['text'] }}</p>
      </div>
      @endforeach
      </div>
    @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn mx-auto'])
  </div>
</div>
