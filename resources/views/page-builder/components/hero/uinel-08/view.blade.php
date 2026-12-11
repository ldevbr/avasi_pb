<div class="overflow-x-clip">
  <section>
    <div class="rounded-b-full">
      <div class="container px-4 mx-auto">
        <div class="relative pt-24 mb-16 xl:mb-0 z-20">
          @if ($elements['badge'] && filled($data['badge']))
          <span class="block mb-9 font-medium tracking-widest uppercase text-center text-sm text-(--b-text)">{{ $data['badge'] }}</span>
          @endif
          <h1 class="max-w-lg mx-auto font-heading font-medium text-center text-9xl md:text-9xl leading-tight text-(--b-heading)">{{ $data['title'] }}</h1>
        </div>
      </div>
      @if ($elements['image'])
      <div class="relative xl:-mt-32">
        @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'w-full', 'placeholderClass' => 'w-full aspect-[4/3]'])
      </div>
      @endif
    </div>
  </section>
</div>
