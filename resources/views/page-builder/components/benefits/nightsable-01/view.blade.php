<div class="relative overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap -m-8">
      <div class="w-full md:w-1/2 p-8">
        <div class="relative z-10 md:max-w-md">
          @if ($elements['badge'] && filled($data['badge']))
          <span class="inline-block mb-4 text-sm text-(--b-accent) font-medium tracking-tighter">{{ $data['badge'] }}</span>
          @endif
          <h2 class="font-heading mb-6 text-7xl text-(--b-heading) tracking-tighter-xl">{{ $data['title'] }}</h2>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="mb-10 text-(--b-heading)/60 md:max-w-xs">{{ $data['subtitle'] }}</p>
          @endif
          @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-block px-8 py-4 tracking-tighter'])
        </div>
      </div>
      @if ($elements['image'])
      <div class="w-full md:w-1/2 p-8">
        @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'md:mr-0 w-full', 'placeholderClass' => 'md:mr-0 w-full aspect-[4/3]'])
      </div>
      @endif
    </div>
  </div>
</div>
