<div class="relative overflow-hidden overflow-x-clip">
  <div class="relative">
    <div class="relative z-10 container px-4 mx-auto">
      <div class="mb-24 text-center md:max-w-4xl mx-auto">
        @if ($elements['badge'] && filled($data['badge']))
        <span class="inline-block mb-2.5 text-sm text-(--b-accent) font-medium tracking-tighter">{{ $data['badge'] }}</span>
        @endif
        <h1 class="font-heading mb-8 text-7xl lg:text-8xl text-(--b-heading) tracking-tighter">{{ $data['title'] }}</h1>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="mb-10 text-lg text-(--b-heading) md:max-w-sm mx-auto">{{ $data['subtitle'] }}</p>
        @endif
        <div class="flex flex-wrap justify-center -m-2">
          <div class="w-auto p-2">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-block px-8 py-4 tracking-tighter border-2'])</div>
          @if ($elements['secondary_button'])
          <div class="w-auto p-2">@include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary inline-block px-8 py-4 tracking-tighter border-2'])</div>
          @endif
        </div>
      </div>
      @if ($elements['image'])
      @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'mx-auto w-full', 'placeholderClass' => 'mx-auto w-full aspect-[4/3]'])
      @endif
    </div>
  </div>
</div>
