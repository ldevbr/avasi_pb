<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="pb-container">
      <div class="flex flex-wrap -mx-4">
        <div class="w-full lg:w-1/2 xl:w-2/5 px-4 mb-16 lg:mb-0">
          <div class="max-w-lg mx-auto lg:mx-0">
            @if ($elements['badge'] && filled($data['badge']))
            <span class="pb-eyebrow inline-block py-1 px-3 mb-5 text-(--b-accent) bg-(--b-accent)/10 rounded-full">{{ $data['badge'] }}</span>
            @endif
            <h1 class="pb-title mb-5 text-(--b-heading)">{{ $data['title'] }}</h1>
            @if ($elements['subtitle'] && filled($data['subtitle']))
            <p class="pb-lead text-(--b-text)">{{ $data['subtitle'] }}</p>
            @endif
          </div>
        </div>
        @if ($elements['image'])
        <div class="w-full lg:w-1/2 xl:w-3/5 px-4">
          @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'block max-w-4xl mx-auto lg:mt-20 xl:mt-0 w-full aspect-[4/3] max-h-[40rem]'])
        </div>
        @endif
      </div>
    </div>
  </div>
</div>
