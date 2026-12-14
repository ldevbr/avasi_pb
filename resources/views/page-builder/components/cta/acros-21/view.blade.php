<div class="relative overflow-hidden overflow-x-clip">
  <div class="pb-container relative">
    <div class="flex flex-wrap -mx-4">
      <div class="w-full lg:w-1/2 px-4">
        <div class="max-w-md lg:max-w-xl py-8 mx-auto">
          @if ($elements['badge'] && filled($data['badge']))
          <div class="pb-eyebrow mb-2 text-(--b-heading)">{{ $data['badge'] }}</div>
          @endif
          <h1 class="pb-title mb-6 text-(--b-heading)">{{ $data['title'] }}</h1>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="pb-lead max-w-md mb-12">{{ $data['subtitle'] }}</p>
          @endif
          <div class="sm:flex items-center">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn w-full sm:w-auto mb-4 sm:mb-0 sm:mr-4'])
            @if ($elements['secondary_button'])
            @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary w-full sm:w-auto'])
            @endif
          </div>
        </div>
      </div>
      @if ($elements['image'])
      <div class="w-full lg:w-1/2 px-4">
        @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'block mx-auto w-full aspect-[4/3] max-h-[40rem]'])
      </div>
      @endif
    </div>
  </div>
</div>
