<div class="relative overflow-hidden overflow-x-clip">
  <div class="relative">
    <div class="pb-container">
      <div class="relative z-10 flex flex-wrap -mx-4">
        <div class="w-full md:w-1/2 px-4 mb-12 md:mb-0">
          @if ($elements['badge'] && filled($data['badge']))
          <span class="pb-eyebrow inline-block py-px px-2 mb-4 text-(--b-button-text) bg-(--b-accent) rounded-full">{{ $data['badge'] }}</span>
          @endif
          <h1 class="pb-display mb-6 text-(--b-heading)">{{ $data['title'] }}</h1>
          @if ($elements['items'] && filled($data['items']))
          @foreach ($data['items'] as $item)
          <p class="mb-8 text-(--b-text)">{{ $item['text'] }}</p>
          @endforeach
          @endif
          <div class="flex flex-wrap mb-8 md:mb-16">
            <div class="w-full md:w-auto py-1 md:py-0 md:mr-4">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn w-full shadow-xs'])</div>
            @if ($elements['secondary_button'])
            <div class="w-full md:w-auto py-1 md:py-0">@include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary w-full shadow-xs'])</div>
            @endif
          </div>
          @if ($elements['logos'] && filled($data['logos']))
          <div class="flex flex-wrap -mx-3">
            @foreach ($data['logos'] as $item)
            <div class="w-full md:w-auto px-3 mb-6 lg:mb-0">
              @include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'mx-auto h-10 w-32'])
            </div>
            @endforeach
            </div>
          @endif
        </div>
        @if ($elements['image'])
        <div class="w-full md:hidden px-4">
          <div class="relative w-58 mx-auto">
            @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'mx-auto w-full aspect-[4/3] max-h-[40rem]'])
          </div>
        </div>
        @endif
      </div>
    </div>
    @if ($elements['image_2'])
    <div class="md:absolute md:-right-96 md:top-1/2 md:transform md:-translate-y-1/2 md:translate-x-64 lg:translate-x-32 xl:-translate-x-7 md:-mt-2 hidden md:block">
      @include('page-builder.partials.image', ['image' => $data['image_2'], 'role' => 'photo', 'frame' => 'relative z-10 w-full aspect-[4/3] max-h-[40rem]'])
    </div>
    @endif
  </div>
</div>
