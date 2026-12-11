<div class="relative font-heading font-medium rounded-t-full overflow-hidden overflow-x-clip">
  <div class="relative container px-4 mx-auto z-10">
    <div class="text-center max-w-2xl mx-auto">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="block mb-9 font-medium uppercase tracking-widest text-xs leading-4 text-(--b-text)">{{ $data['badge'] }}</span>
      @endif
      <h2 class="mb-9 font-heading text-9xl md:text-9xl xl:text-9xl leading-tight text-(--b-heading)">{{ $data['title'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="mb-14 xl:mb-16 font-sans font-normal text-lg leading-6 text-(--b-text)">{{ $data['subtitle'] }}</p>
      @endif
      @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-block py-5 px-10 text-xl leading-6 font-medium tracking-tighter font-heading'])
    </div>
  </div>
</div>
