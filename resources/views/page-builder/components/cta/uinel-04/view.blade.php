<div class="font-medium text-(--b-background) rounded-t-full overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="max-w-5xl mx-auto text-center">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="inline-block py-3 px-7 mb-10 font-medium text-xl leading-5 text-(--b-accent) border border-(--b-accent) rounded-4xl">{{ $data['badge'] }}</span>
      @endif
      <h2 class="mb-14 xl:mb-16 font-heading text-9xl md:text-9xl xl:text-9xl leading-tight text-(--b-heading)">{{ $data['title'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="mb-14 xl:mb-16 font-normal text-base text-(--b-text) leading-6">{{ $data['subtitle'] }}</p>
      @endif
      @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-block py-5 px-10 text-xl leading-6 font-medium tracking-tighter font-heading'])
    </div>
  </div>
</div>
