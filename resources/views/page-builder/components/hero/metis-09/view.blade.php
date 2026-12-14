<div class="bg-no-repeat overflow-x-clip">
  <div class="pb-container">
    <div class="pt-12 text-center">
      <div class="max-w-lg mx-auto mb-8">
        <h2 class="pb-display mb-4 text-(--b-heading)">{{ $data['title'] }} <span class="text-(--b-accent)">{{ $data['title_highlight'] }}</span> {{ $data['title_end'] }}</h2>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="pb-lead text-(--b-text)">{{ $data['subtitle'] }}</p>
        @endif
      </div>
      <div>@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn sm:inline-block mb-4 sm:mb-0 sm:mr-3'])
        @if ($elements['secondary_button'])
        @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary sm:inline-block'])
        @endif
      </div>
    </div>
  </div>
  @if ($elements['image'])
  <div class="pb-container relative mt-16 md:mt-8 mb-8">
    <div class="absolute">
      @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'pb-media w-full aspect-[4/3] max-h-[40rem]'])
    </div>
  </div>
  @endif
  <div class="pb-container">
    <div class="flex flex-wrap justify-between pt-8 pb-16">
      <div class="flex w-1/2 lg:w-auto py-4">
        <div class="pb-card flex justify-center items-center bg-(--b-surface) h-12 w-12 sm:h-20 sm:w-20">
        </div>
        <div class="sm:py-2 ml-2 sm:ml-6">
          @if ($elements['note'] && filled($data['note']))
          <span>{{ $data['note'] }}</span>
          @endif
          @if ($elements['extra_text'] && filled($data['extra_text']))
          <p class="text-sm text-(--b-text)">{{ $data['extra_text'] }}</p>
          @endif
        </div>
      </div>
      @if ($elements['stats'] && filled($data['stats']))
      @foreach ($data['stats'] as $item)
      <div class="flex w-1/2 lg:w-auto py-4">
        <div class="pb-card flex justify-center items-center bg-(--b-surface) h-12 w-12 sm:h-20 sm:w-20">
          @include('page-builder.partials.image', ['image' => $item['image'], 'role' => 'photo', 'frame' => 'h-6 sm:h-8 w-full'])
        </div>
        <div class="sm:py-2 ml-2 sm:ml-6">
          <span class="pb-stat">{{ $item['value'] }}</span>
          <p class="text-sm text-(--b-text)">{{ $item['label'] }}</p>
        </div>
      </div>
      @endforeach
      @endif
      </div>
  </div>
</div>
