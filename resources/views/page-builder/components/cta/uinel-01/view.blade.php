<div class="relative text-(--b-background) overflow-hidden rounded-t-full overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="md:grid md:grid-cols-2 md:items-center md:gap-16">
      <div class="relative mb-10 md:mb-0 text-center md:text-left z-10">
        @if ($elements['badge'] && filled($data['badge']))
        <span class="inline-block py-3 px-7 mb-10 text-lg font-medium font-heading leading-5 text-(--b-accent) border border-(--b-accent) rounded-4xl" href="#">{{ $data['badge'] }}</span>
        @endif
        <h2 class="mb-20 xl:mb-24 font-heading font-medium text-9xl md:text-9xl xl:text-9xl leading-tight text-(--b-heading)">{{ $data['title'] }}</h2>
        @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-block py-5 px-10 text-xl leading-6 font-medium tracking-tighter font-heading'])
      </div>
      @if ($elements['image'])
      @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'w-full', 'placeholderClass' => 'w-full aspect-[4/3]'])
      @endif
    </div>
  </div>
</div>
