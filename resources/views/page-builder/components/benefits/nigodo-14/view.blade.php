<div class="relative overflow-hidden overflow-x-clip">
  <div class="pb-container relative">
    <div class="flex flex-wrap -mx-4 items-center">
      @if ($elements['image'])
      <div class="w-full lg:w-1/2 px-4 order-last lg:order-first">
        @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'block lg:max-w-lg w-full h-156 border-3 border-(--b-accent) shadow-lg pb-media'])
      </div>
      @endif
      <div class="w-full lg:w-1/2 px-4 mb-12 lg:mb-0">
        @if ($elements['badge'] && filled($data['badge']))
        <span class="pb-eyebrow text-(--b-accent)">{{ $data['badge'] }}</span>
        @endif
        <h1 class="pb-title mt-2 mb-10 text-(--b-heading)">{{ $data['title'] }}</h1>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="pb-lead mb-8">{{ $data['subtitle'] }}</p>
        @endif
        @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn w-full md:w-auto shadow-sm'])
      </div>
    </div>
  </div>
</div>
