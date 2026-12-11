<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap items-center -mx-4 -mb-8">
      <div class="w-full md:w-1/2 lg:w-1/4 px-4 mb-8 text-center">
        <h3 class="mb-2 text-5xl lg:text-6xl font-bold font-heading text-(--b-heading)">{{ $data['title'] }}</h3>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="text-lg text-(--b-text)">{{ $data['subtitle'] }}</p>
        @endif
      </div>
      <div class="w-full md:w-1/2 lg:w-1/4 px-4 mb-8 text-center">
        @if ($elements['extra_text'] && filled($data['extra_text']))
        <h3 class="mb-2 text-5xl lg:text-6xl font-bold font-heading text-(--b-heading)">{{ $data['extra_text'] }}</h3>
        @endif
        @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
        <p class="text-lg text-(--b-text)">{{ $data['extra_text_2'] }}</p>
        @endif
      </div>
      <div class="w-full md:w-1/2 lg:w-1/4 px-4 mb-8 text-center">
        @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
        <h3 class="mb-2 text-5xl lg:text-6xl font-bold font-heading text-(--b-heading)">{{ $data['extra_text_3'] }}</h3>
        @endif
        @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
        <p class="text-lg text-(--b-text)">{{ $data['extra_text_4'] }}</p>
        @endif
      </div>
      <div class="w-full md:w-1/2 lg:w-1/4 px-4 mb-8 text-center">
        @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
        <h3 class="mb-2 text-5xl lg:text-6xl font-bold font-heading text-(--b-heading)">{{ $data['extra_text_5'] }}</h3>
        @endif
        @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
        <p class="text-lg text-(--b-text)">{{ $data['extra_text_6'] }}</p>
        @endif
      </div>
    </div>
  </div>
</div>
