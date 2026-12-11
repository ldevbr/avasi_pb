<div class="overflow-x-clip">
  <section class="overflow-hidden">
    <div class="rounded-b-full">
      <div class="container px-4 mx-auto">
        <div class="relative pt-24 z-20 mb-16 xl:mb-0">
          @if ($elements['badge'] && filled($data['badge']))
          <span class="block mb-9 font-medium uppercase text-center tracking-widest text-xs text-(--b-button-text)">{{ $data['badge'] }}</span>
          @endif
          <h1 class="max-w-4xl mx-auto font-heading font-medium text-center text-(--b-button-text) text-9xl md:text-9xl leading-tight">{{ $data['title'] }}</h1>
        </div>
      </div>
      @if ($elements['image'])
      <div class="relative xl:-mt-48 mx-auto">
        @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'w-full', 'placeholderClass' => 'w-full aspect-[4/3]'])
      </div>
      @endif
    </div>
  </section>
</div>
