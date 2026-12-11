<div class="relative overflow-hidden overflow-x-clip">
  <div class="relative">
    <div class="relative z-10 container px-4 mx-auto">
      <div class="relative mb-24 text-center md:max-w-4xl mx-auto">
        @if ($elements['badge'] && filled($data['badge']))
        <span class="inline-block mb-2.5 text-sm text-(--b-accent) font-medium tracking-tighter">{{ $data['badge'] }}</span>
        @endif
        <h1 class="font-heading mb-10 text-7xl lg:text-8xl xl:text-9xl text-(--b-heading) tracking-tighter">{{ $data['title'] }}</h1>
        @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-block px-8 py-4 tracking-tighter'])
      </div>
      @if ($elements['image'])
      <div class="relative mx-auto">
        @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'w-full', 'placeholderClass' => 'w-full aspect-[4/3]'])
      </div>
      @endif
    </div>
  </div>
</div>
