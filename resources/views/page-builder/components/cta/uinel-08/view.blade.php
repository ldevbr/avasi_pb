<div class="relative font-heading font-medium text-(--b-heading) rounded-t-full overflow-hidden overflow-x-clip">
  <div class="relative container px-4 mx-auto z-10">
    <div class="md:grid md:grid-cols-2 lg:items-center gap-8">
      <div class="mb-20 md:mb-0 text-center md:text-left">
        <h2 class="mb-14 xl:mb-16 text-9xl md:text-9xl xl:text-9xl font-heading leading-tight text-(--b-heading)">{{ $data['title'] }}</h2>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="mb-14 xl:mb-16 font-sans font-normal text-base leading-6">{{ $data['subtitle'] }}</p>
        @endif
        @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary inline-block py-5 px-10 text-xl leading-6 font-medium tracking-tighter font-heading'])
      </div>
      @if ($elements['image'])
      @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'md:mr-0 mx-auto w-full', 'placeholderClass' => 'md:mr-0 mx-auto w-full aspect-[4/3]'])
      @endif
    </div>
  </div>
</div>
