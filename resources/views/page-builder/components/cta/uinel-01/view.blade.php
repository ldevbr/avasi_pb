<div class="relative text-(--b-heading) overflow-hidden rounded-t-full overflow-x-clip">
  <div class="pb-container">
    <div class="md:grid md:grid-cols-2 md:items-center md:gap-16">
      <div class="relative mb-10 md:mb-0 text-center md:text-left z-10">
        @if ($elements['badge'] && filled($data['badge']))
        <span class="pb-eyebrow pb-card inline-block py-3 px-7 mb-10 text-(--b-accent) border border-(--b-accent)" href="#">{{ $data['badge'] }}</span>
        @endif
        <h2 class="pb-title mb-20 xl:mb-24 text-(--b-heading)">{{ $data['title'] }}</h2>
        @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn'])
      </div>
      @if ($elements['image'])
      @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'w-full aspect-[4/3] max-h-[40rem]'])
      @endif
    </div>
  </div>
</div>
