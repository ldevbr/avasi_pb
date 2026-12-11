<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap -mx-4">
      <div class="w-full md:w-1/3 px-4 mb-8 md:mb-0">
        <div class="flex items-center justify-center p-12 lg:p-20 bg-(--b-background) shadow-lg">
          <div class="text-center">
            @if ($elements['badge'] && filled($data['badge']))
            <p class="text-sm text-(--b-text) mb-2">{{ $data['badge'] }}</p>
            @endif
            <h2 class="text-4xl font-heading text-(--b-heading)">{{ $data['title'] }}</h2>
          </div>
        </div>
      </div>
      <div class="w-full md:w-1/3 px-4 mb-8 md:mb-0">
        <div class="flex items-center justify-center p-12 lg:p-20 bg-(--b-background) shadow-lg">
          <div class="text-center">
            @if ($elements['subtitle'] && filled($data['subtitle']))
            <p class="text-sm text-(--b-text) mb-2">{{ $data['subtitle'] }}</p>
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
            <p class="text-sm text-(--b-text) mb-2">{{ $data['extra_text_2'] }}</p>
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
