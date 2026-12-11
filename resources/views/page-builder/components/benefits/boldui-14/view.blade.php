<div class="overflow-x-hidden bg-cover bg-no-repeat overflow-x-clip relative">
  @if ($elements['background'] && ($backgroundUrl = $pb->image($data['background'])))
  <img src="{{ $backgroundUrl }}" alt="" class="absolute inset-0 size-full object-cover" aria-hidden="true">
  <div class="absolute inset-0 bg-(--b-background)/60" aria-hidden="true"></div>
  @endif
  <div class="container mx-auto px-4 relative">
    <div class="max-w-md mx-auto mb-20 text-center">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="text-lg font-semibold text-(--b-accent)">{{ $data['badge'] }}</span>
      @endif
      <h2 class="mt-6 mb-6 text-2xl text-(--b-heading) uppercase font-heading">{{ $data['title'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="text-lg text-(--b-text)">{{ $data['subtitle'] }}</p>
      @endif
    </div>
    <div class="flex flex-wrap justify-between -mx-4">
      <div class="relative w-full md:w-1/3 lg:max-w-xs px-4 mb-10 lg:mb-0">
        <div class="relative h-52 w-52">
        </div>
      </div>
      <div class="relative w-full md:w-1/3 lg:max-w-xs px-4 mb-10 lg:mb-0">
        <div class="relative h-52 w-52">
        </div>
      </div>
      <div class="relative w-full md:w-1/3 lg:max-w-xs px-4">
        <div class="relative h-52 w-52">
        </div>
      </div>
    </div>
  </div>
</div>
