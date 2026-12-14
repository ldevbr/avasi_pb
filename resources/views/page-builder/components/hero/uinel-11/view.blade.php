<div class="overflow-x-clip">
  <section class="overflow-hidden">
    <div class="rounded-b-full">
      <div class="pb-container">
        <div class="relative pt-24 z-20 mb-16 xl:mb-0">
          @if ($elements['badge'] && filled($data['badge']))
          <span class="pb-eyebrow block mb-9 text-center text-(--b-heading)">{{ $data['badge'] }}</span>
          @endif
          <h1 class="pb-display max-w-4xl mx-auto text-center text-(--b-heading)">{{ $data['title'] }}</h1>
        </div>
      </div>
      @if ($elements['image'])
      <div class="relative xl:-mt-48 mx-auto">
        @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'w-full aspect-[4/3] max-h-[40rem]'])
      </div>
      @endif
    </div>
  </section>
</div>
