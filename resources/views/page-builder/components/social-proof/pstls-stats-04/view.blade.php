<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap -mx-4 justufy-center">
      <div class="w-full md:w-1/2 lg:w-1/5 px-4 mb-12 lg:mb-0">
        <div class="text-center">
          @if ($elements['badge'] && filled($data['badge']))
          <p class="text-sm text-(--b-text) mb-2">{{ $data['badge'] }}</p>
          @endif
          <h2 class="text-3xl font-heading text-(--b-heading)">{{ $data['title'] }}</h2>
        </div>
      </div>
      <div class="w-full md:w-1/2 lg:w-1/5 px-4 mb-12 lg:mb-0">
        <div class="text-center">
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="text-sm text-(--b-text) mb-2">{{ $data['subtitle'] }}</p>
          @endif
          @if ($elements['extra_text'] && filled($data['extra_text']))
          <h2 class="text-3xl font-heading text-(--b-heading)">{{ $data['extra_text'] }}</h2>
          @endif
        </div>
      </div>
      <div class="w-full md:w-1/2 lg:w-1/5 px-4 mb-12 lg:mb-0">
        <div class="text-center">
          @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
          <p class="text-sm text-(--b-text) mb-2">{{ $data['extra_text_2'] }}</p>
          @endif
          @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
          <h2 class="text-3xl font-heading text-(--b-heading)">{{ $data['extra_text_3'] }}</h2>
          @endif
        </div>
      </div>
      <div class="w-full md:w-1/2 lg:w-1/5 px-4 mb-12 lg:mb-0">
        <div class="text-center">
          @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
          <p class="text-sm text-(--b-text) mb-2">{{ $data['extra_text_4'] }}</p>
          @endif
          @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
          <h2 class="text-3xl font-heading text-(--b-heading)">{{ $data['extra_text_5'] }}</h2>
          @endif
        </div>
      </div>
      <div class="w-full lg:w-1/5 px-4">
        <div class="text-center">
          @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
          <p class="text-sm text-(--b-text) mb-2">{{ $data['extra_text_6'] }}</p>
          @endif
          @if ($elements['extra_text_7'] && filled($data['extra_text_7']))
          <h2 class="text-3xl font-heading text-(--b-heading)">{{ $data['extra_text_7'] }}</h2>
          @endif
        </div>
      </div>
    </div>
  </div>
</div>
