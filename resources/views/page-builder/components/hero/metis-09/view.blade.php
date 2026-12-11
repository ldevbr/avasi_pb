<div class="bg-no-repeat overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="pt-12 text-center">
      <div class="max-w-lg mx-auto mb-8">
        <h2 class="text-3xl md:text-4xl mb-4 font-bold font-heading text-(--b-heading)">{{ $data['title'] }} <span class="text-(--b-accent)">{{ $data['title_highlight'] }}</span> {{ $data['title_end'] }}</h2>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="text-(--b-text) leading-relaxed">{{ $data['subtitle'] }}</p>
        @endif
      </div>
      <div>@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn block sm:inline-block py-4 px-8 mb-4 sm:mb-0 sm:mr-3 text-xs text-center font-semibold leading-none'])
        @if ($elements['secondary_button'])
        @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary block sm:inline-block py-4 px-8 text-xs text-center font-semibold leading-none'])
        @endif
      </div>
    </div>
  </div>
  @if ($elements['image'])
  <div class="relative max-w-6xl mt-16 md:mt-8 mb-8 mx-auto">
    <div class="absolute">
      @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'rounded-sm w-full', 'placeholderClass' => 'rounded-sm w-full aspect-[4/3]'])
    </div>
  </div>
  @endif
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap justify-between pt-8 pb-16">
      <div class="flex w-1/2 lg:w-auto py-4">
        <div class="flex justify-center items-center bg-(--b-surface) rounded-xl h-12 w-12 sm:h-20 sm:w-20">
        </div>
        <div class="sm:py-2 ml-2 sm:ml-6">
          @if ($elements['note'] && filled($data['note']))
          <span class="sm:text-2xl font-bold font-heading">{{ $data['note'] }}</span>
          @endif
          @if ($elements['extra_text'] && filled($data['extra_text']))
          <p class="text-xs sm:text-base text-(--b-text)">{{ $data['extra_text'] }}</p>
          @endif
        </div>
      </div>
      @if ($elements['stats'] && filled($data['stats']))
      @foreach ($data['stats'] as $item)
      <div class="flex w-1/2 lg:w-auto py-4">
        <div class="flex justify-center items-center bg-(--b-surface) rounded-xl h-12 w-12 sm:h-20 sm:w-20">
          @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'h-6 sm:h-8', 'placeholderClass' => 'h-6 sm:h-8 w-full'])
        </div>
        <div class="sm:py-2 ml-2 sm:ml-6">
          <span class="sm:text-2xl font-bold font-heading">{{ $item['value'] }}</span>
          <p class="text-xs sm:text-base text-(--b-text)">{{ $item['label'] }}</p>
        </div>
      </div>
      @endforeach
      @endif
      </div>
  </div>
</div>
