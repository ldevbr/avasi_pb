<div class="relative font-heading font-medium text-(--b-heading) rounded-t-full overflow-hidden overflow-x-clip">
  <div class="pb-container relative z-10">
    <div class="md:grid md:grid-cols-2 lg:items-center gap-8">
      <div class="mb-20 md:mb-0 text-center md:text-left">
        <h2 class="pb-title mb-14 xl:mb-16 text-(--b-heading)">{{ $data['title'] }}</h2>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="pb-lead mb-14 xl:mb-16">{{ $data['subtitle'] }}</p>
        @endif
        @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary'])
      </div>
      @if ($elements['image'])
      @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'md:mr-0 mx-auto w-full aspect-[4/3] max-h-[40rem]'])
      @endif
    </div>
  </div>
</div>
