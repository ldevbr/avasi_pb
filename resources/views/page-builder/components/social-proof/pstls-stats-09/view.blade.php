<div class="relative overflow-x-clip">@if ($elements['background'] && ($backgroundUrl = $pb->image($data['background'])))
<img src="{{ $backgroundUrl }}" alt="" class="absolute top-0 left-0 w-full h-full opacity-50 object-cover" aria-hidden="true">
<div class="absolute inset-0 bg-(--b-background)/60" aria-hidden="true"></div>
@endif
  <div class="container px-4 mx-auto relative">
    <div class="flex flex-wrap -mx-4">
      <div class="w-full md:w-1/3 px-4 mb-8 md:mb-0">
        <div class="flex items-center justify-center p-12 lg:p-20 bg-(--b-background) shadow-lg">
          <div class="text-center">
            @if ($elements['badge'] && filled($data['badge']))
            <p class="text-sm text-(--b-heading) mb-2">{{ $data['badge'] }}</p>
            @endif
            <h2 class="text-4xl font-heading text-(--b-heading)">{{ $data['title'] }}</h2>
          </div>
        </div>
      </div>
      <div class="w-full md:w-1/3 px-4 mb-8 md:mb-0">
        <div class="flex items-center justify-center p-12 lg:p-20 bg-(--b-background) shadow-lg">
          <div class="text-center">
            @if ($elements['subtitle'] && filled($data['subtitle']))
            <p class="text-sm text-(--b-heading) mb-2">{{ $data['subtitle'] }}</p>
            @endif
            @if ($elements['extra_text'] && filled($data['extra_text']))
            <h2 class="text-4xl font-heading text-(--b-heading)">{{ $data['extra_text'] }}</h2>
            @endif
          </div>
        </div>
      </div>
      <div class="w-full md:w-1/3 px-4">
        <div class="flex items-center justify-center p-12 lg:p-20 bg-(--b-background) shadow-lg">
          <div class="text-center">
            @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
            <p class="text-sm text-(--b-heading) mb-2">{{ $data['extra_text_2'] }}</p>
            @endif
            @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
            <h2 class="text-4xl font-heading text-(--b-heading)">{{ $data['extra_text_3'] }}</h2>
            @endif
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
