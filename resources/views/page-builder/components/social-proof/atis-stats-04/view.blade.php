<div class="overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="flex flex-wrap text-center">
      <div class="mb-8 w-full md:w-1/2 lg:w-1/4">
        <h4 class="mb-2 text-(--b-text)">{{ $data['title'] }}</h4>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <span class="text-3xl lg:text-4xl font-bold">{{ $data['subtitle'] }}</span>
        @endif
      </div>
      <div class="mb-8 w-full md:w-1/2 lg:w-1/4">
        @if ($elements['extra_text'] && filled($data['extra_text']))
        <h4 class="mb-2 text-(--b-text)">{{ $data['extra_text'] }}</h4>
        @endif
        @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
        <span class="text-3xl lg:text-4xl font-bold">{{ $data['extra_text_2'] }}</span>
        @endif
      </div>
      <div class="mb-8 w-full md:w-1/2 lg:w-1/4">
        @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
        <h4 class="mb-2 text-(--b-text)">{{ $data['extra_text_3'] }}</h4>
        @endif
        @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
        <span class="text-3xl lg:text-4xl font-bold">{{ $data['extra_text_4'] }}</span>
        @endif
      </div>
      <div class="mb-8 w-full md:w-1/2 lg:w-1/4">
        @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
        <h4 class="mb-2 text-(--b-text)">{{ $data['extra_text_5'] }}</h4>
        @endif
        @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
        <span class="text-3xl lg:text-4xl font-bold">{{ $data['extra_text_6'] }}</span>
        @endif
      </div>
    </div>
  </div>
</div>
