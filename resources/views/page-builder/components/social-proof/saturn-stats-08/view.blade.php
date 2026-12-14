<div class="relative overflow-hidden overflow-x-clip">
  <div class="pb-container relative">
    <div class="pb-container">
      <div class="flex flex-wrap -mx-4 mb-24 items-end">
        <div class="w-full lg:w-1/2 px-4 mb-8 lg:mb-0">
          <div class="max-w-md md:max-w-lg">
            @if ($elements['badge'] && filled($data['badge']))
            <span class="pb-eyebrow inline-block py-1 px-3 mb-5 text-(--b-accent) bg-(--b-accent)/10 rounded-full">{{ $data['badge'] }}</span>
            @endif
            <h1 class="pb-title text-(--b-heading)">{{ $data['title'] }}</h1>
          </div>
        </div>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <div class="w-full lg:w-1/2 px-4">
          <div class="max-w-md lg:ml-auto lg:pb-3">
            <p class="pb-lead text-(--b-heading)">{{ $data['subtitle'] }}</p>
          </div>
        </div>
        @endif
      </div>
      @if ($elements['stats'] && filled($data['stats']))
      <div class="flex flex-wrap -mx-4">
        @foreach ($data['stats'] as $item)
        <div class="relative w-full md:w-1/3 px-4 pb-9 md:pb-0 mb-12 lg:mb-0">
          <div class="text-center">
            <span class="pb-stat block text-(--b-heading) mb-5">{{ $item['value'] }}</span>
            <span class="text-(--b-heading)">{{ $item['label'] }}</span>
          </div>
        </div>
        @endforeach
        </div>
      @endif
    </div>
  </div>
</div>
