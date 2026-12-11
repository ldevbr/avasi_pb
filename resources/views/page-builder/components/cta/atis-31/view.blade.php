<div class="overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="flex flex-wrap items-center justify-center -mx-4">
      <div class="w-full lg:w-1/2 px-4 order-1 lg:order-0">
        <h2 class="mb-4 text-4xl md:text-5xl font-bold font-heading text-(--b-heading)">{{ $data['title'] }}</h2>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="mb-8 text-(--b-text) leading-loose">{{ $data['subtitle'] }}</p>
        @endif
        @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-block py-2 px-6 font-bold leading-loose'])
      </div>
      @if ($elements['image'])
      <div class="w-full lg:w-1/2 px-4 order-0 lg:order-1 mb-8 lg:mb-0">
        @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'w-full', 'placeholderClass' => 'w-full aspect-[4/3]'])
      </div>
      @endif
    </div>
  </div>
</div>
