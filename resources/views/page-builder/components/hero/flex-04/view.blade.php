<div class="relative overflow-hidden overflow-x-clip">
  <div>
    <div class="pb-container">
      <div class="flex flex-wrap xl:items-center -mx-4">
        <div class="w-full md:w-1/2 px-4 mb-16 md:mb-0">
          @if ($elements['badge'] && filled($data['badge']))
          <span class="pb-eyebrow inline-block py-px px-2 mb-4 text-(--b-button-text) bg-(--b-accent) rounded-full">{{ $data['badge'] }}</span>
          @endif
          <h1 class="pb-display mb-6 text-(--b-heading)">{{ $data['title'] }}</h1>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="pb-lead mb-8 text-(--b-text)">{{ $data['subtitle'] }}</p>
          @endif
          <div class="flex flex-wrap">
            <div class="w-full md:w-auto py-1 md:py-0 md:mr-4">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn w-full shadow-xs'])</div>
            @if ($elements['secondary_button'])
            <div class="w-full md:w-auto py-1 md:py-0">@include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary w-full shadow-xs'])</div>
            @endif
          </div>
        </div>
        @if ($elements['image'])
        <div class="w-full md:w-1/2 px-4">
          <div class="relative mx-auto md:mr-0">
            @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'relative pb-media w-full aspect-[4/3] max-h-[40rem]'])
          </div>
        </div>
        @endif
      </div>
    </div>
  </div>
</div>
