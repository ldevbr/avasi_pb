<div class="relative font-heading font-medium text-(--b-heading) overflow-hidden rounded-t-full overflow-x-clip">
  <div class="relative container px-4 mx-auto z-10 text-center">
    @if ($elements['badge'] && filled($data['badge']))
    <span class="inline-block mb-10 py-3 px-7 font-medium text-lg leading-5 border border-(--b-text)/20 rounded-4xl">{{ $data['badge'] }}</span>
    @endif
    <h2 class="mb-14 xl:mb-16 font-heading text-9xl md:text-9xl xl:text-9xl leading-tight text-(--b-heading)">{{ $data['title'] }}</h2>
    @if ($elements['subtitle'] && filled($data['subtitle']))
    <p class="mb-14 xl:mb-16 font-sans font-normal text-base leading-6">{{ $data['subtitle'] }}</p>
    @endif
    @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary inline-block py-5 px-10 text-xl leading-6 font-medium tracking-tighter font-heading'])
  </div>
</div>
