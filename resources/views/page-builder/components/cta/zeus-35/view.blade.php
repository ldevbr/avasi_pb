<div class="relative overflow-hidden overflow-x-clip">
  @if ($elements['images'] && filled($data['images']))
  <div class="hidden lg:block absolute bottom-0 right-0">
    @foreach ($data['images'] as $item)
    @include('page-builder.partials.image', ['image' => $item['image'], 'role' => 'photo', 'frame' => 'ml-auto h-64 w-full'])
    @endforeach
    </div>
  @endif
  <div class="pb-container relative">
    <div class="relative flex flex-wrap items-center -mx-4">
      <div class="w-full lg:w-1/2 px-4 mb-12 lg:mb-0">
        <div class="max-w-lg">
          @if ($elements['badge'] && filled($data['badge']))
          <span class="pb-eyebrow text-(--b-accent)">{{ $data['badge'] }}</span>
          @endif
          <h2 class="pb-title mt-8 mb-6 lg:mb-10 lg:pr-8 text-(--b-heading)">{{ $data['title'] }}</h2>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="pb-lead mb-6 lg:mb-12 text-(--b-text)">{{ $data['subtitle'] }}</p>
          @endif
          @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn'])
        </div>
      </div>
      @if ($elements['image'])
      <div class="w-full lg:w-1/2 px-4">
        @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'lg:max-w-2xl pb-media w-full aspect-[4/3] max-h-[40rem]'])
      </div>
      @endif
    </div>
  </div>
</div>
