<div class="relative overflow-x-clip">@if ($elements['background'] && ($backgroundUrl = $pb->image($data['background'])))
<img src="{{ $backgroundUrl }}" alt="" class="absolute top-0 left-0 w-full h-full opacity-50 object-cover" aria-hidden="true">
<div class="absolute inset-0 bg-(--b-background)/60" aria-hidden="true"></div>
@endif
  <div class="pb-container relative">
    <div class="flex flex-wrap -mx-4 items-center">
      <div class="w-full md:w-1/2 lg:w-1/4 px-4 mb-8 lg:mb-0">
        <div class="flex w-full items-center justify-center relative">
          <div class="text-center absolute top-1/2 left-1/2 transform -translate-y-1/2 -translate-x-1/2">
            @if ($elements['badge'] && filled($data['badge']))
            <p class="pb-eyebrow text-(--b-accent) mb-2">{{ $data['badge'] }}</p>
            @endif
            <h2 class="pb-title text-(--b-heading)">{{ $data['title'] }}</h2>
          </div>
        </div>
      </div>
      <div class="w-full md:w-1/2 lg:w-1/4 px-4 mb-8 lg:mb-0">
        <div class="flex w-full items-center justify-center relative">
        </div>
      </div>
      <div class="w-full md:w-1/2 lg:w-1/4 px-4 mb-8 lg:mb-0">
        <div class="flex w-full items-center justify-center relative">
        </div>
      </div>
      <div class="w-full md:w-1/2 lg:w-1/4 px-4 mb-8 lg:mb-0">
        <div class="flex w-full items-center justify-center relative">
        </div>
      </div>
    </div>
  </div>
</div>
