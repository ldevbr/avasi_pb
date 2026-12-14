<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-wrap lg:items-center -mx-4">
      <div class="w-full md:w-1/2 px-4 mb-16 md:mb-0">
        @if ($elements['badge'] && filled($data['badge']))
        <span class="pb-eyebrow inline-block py-px px-2 mb-4 text-(--b-accent) bg-(--b-accent)/10 rounded-full shadow-xs">{{ $data['badge'] }}</span>
        @endif
        <h1 class="pb-title mb-8 text-(--b-heading)">{{ $data['title'] }}</h1>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="pb-lead mb-6 text-(--b-text)">{{ $data['subtitle'] }}</p>
        @endif
        @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn w-full md:w-auto shadow-xs'])
      </div>
      @if ($elements['image'])
      <div class="w-full md:w-1/2 px-4">
        <div class="relative mx-auto md:mr-0">
          @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'w-full aspect-[4/3] max-h-[40rem]'])
        </div>
      </div>
      @endif
    </div>
  </div>
</div>
