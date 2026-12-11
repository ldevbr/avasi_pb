<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap justify-between">
      <div class="flex w-1/2 lg:w-auto py-4">
        <div class="flex justify-center items-center bg-(--b-surface) rounded-xl h-12 w-12 sm:h-20 sm:w-20">
        </div>
        <div class="sm:py-2 ml-2 sm:ml-6">
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <span class="sm:text-2xl font-bold font-heading">{{ $data['subtitle'] }}</span>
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
