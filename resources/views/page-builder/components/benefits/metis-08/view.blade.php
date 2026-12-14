<div class="overflow-x-hidden overflow-x-clip">
  <div class="flex flex-wrap">
    <div class="flex order-1 lg:order-0 w-full lg:w-1/2 lg:h-128 lg:max-w-lg lg:ml-auto px-4 lg:pr-24 xl:pr-4">
      <div class="my-auto mx-auto pt-8 lg:pt-0 max-w-2xl lg:max-w-lg">
        <h2 class="pb-title mb-4 text-(--b-heading)">{{ $data['title'] }} <span class="text-(--b-accent)">{{ $data['title_highlight'] }}</span> {{ $data['title_end'] }}</h2>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="pb-lead text-(--b-text) mb-6">{{ $data['subtitle'] }}</p>
        @endif
        @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn'])
      </div>
    </div>
    @if ($elements['image'])
    <div class="relative order-0 lg:order-1 w-full lg:w-1/2 px-4 lg:h-128">
      <div class="pb-container relative lg:absolute right-0 top-0 lg:-mr-64">
        <div class="absolute">
          @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'w-full h-full'])
        </div>
      </div>
    </div>
    @endif
  </div>
</div>
