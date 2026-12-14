<div class="font-medium rounded-b-full overflow-x-clip">
  <div class="pb-container">
    @if ($elements['badge'] && filled($data['badge']))
    <span class="pb-eyebrow mb-9 block text-center text-(--b-text)">{{ $data['badge'] }}</span>
    @endif
    <h2 class="pb-title mb-28 2xl:mb-32 text-center text-(--b-heading)">{{ $data['title'] }}</h2>
    <div class="mb-24 md:grid md:grid-cols-2 justify-center md:gap-16 md:gap-y-20">
      @foreach ($data['benefits'] as $item)
      <div class="pb-card relative pt-20 pb-14 px-8 md:px-20 mb-20 md:mb-0 bg-(--b-background) text-center md:text-left">
        <h3 class="pb-heading mb-4 text-(--b-heading)">{{ $item['title'] }}</h3>
        <p class="text-(--b-text)">{{ $item['text'] }}</p>
      </div>
      @endforeach
      </div>
    @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn mx-auto'])
  </div>
</div>
