<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-wrap items-center -mx-4">
      @if ($elements['image'])
      <div class="w-full md:w-1/2 px-4 order-1 md:order-0">
        @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'w-full pb-media aspect-[4/3] max-h-[40rem]'])
      </div>
      @endif
      <div class="w-full md:w-1/2 px-4 md:order-1 mb-12 md:mb-0">
        <div class="lg:max-w-md lg:ml-auto">
          <h2 class="pb-title mb-4 lg:mb-8 text-(--b-heading)">{{ $data['title'] }}</h2>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="pb-lead mb-6 text-(--b-text)">{{ $data['subtitle'] }}</p>
          @endif
          @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary'])
        </div>
      </div>
    </div>
  </div>
</div>
