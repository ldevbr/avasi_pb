<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap items-center -mx-4">
      @if ($elements['image'])
      <div class="w-full md:w-1/2 px-4 order-1 md:order-0">
        @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'w-full object-cover rounded-lg', 'placeholderClass' => 'w-full object-cover rounded-lg aspect-[4/3]'])
      </div>
      @endif
      <div class="w-full md:w-1/2 px-4 md:order-1 mb-12 md:mb-0">
        <div class="lg:max-w-md lg:ml-auto">
          <h2 class="mb-4 lg:mb-8 text-4xl lg:text-5xl font-bold font-heading text-(--b-heading)">{{ $data['title'] }}</h2>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="mb-6 text-lg text-(--b-text) leading-loose">{{ $data['subtitle'] }}</p>
          @endif
          @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary inline-block px-6 py-2 text-sm font-bold leading-loose'])
        </div>
      </div>
    </div>
  </div>
</div>
