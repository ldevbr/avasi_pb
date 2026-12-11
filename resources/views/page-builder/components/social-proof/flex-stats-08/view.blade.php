<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap justify-center text-center -mx-4">
      <div class="w-full md:w-1/3 lg:w-1/4 px-4 mb-8 lg:mb-0">
        <h2 class="mb-2 text-4xl md:text-5xl font-bold text-(--b-accent) tracking-tighter">{{ $data['title'] }}</h2>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="text-lg md:text-xl text-(--b-text) font-medium">{{ $data['subtitle'] }}</p>
        @endif
      </div>
      <div class="w-full md:w-1/3 lg:w-1/4 px-4 mb-8 lg:mb-0">
        @if ($elements['extra_text'] && filled($data['extra_text']))
        <h2 class="mb-2 font-bold text-4xl md:text-5xl text-(--b-accent) tracking-tighter">{{ $data['extra_text'] }}</h2>
        @endif
        @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
        <p class="text-lg md:text-xl text-(--b-text) font-medium">{{ $data['extra_text_2'] }}</p>
        @endif
      </div>
      <div class="w-full md:w-1/3 lg:w-1/4 px-4 mb-8 lg:mb-0">
        @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
        <h2 class="mb-2 font-bold text-4xl md:text-5xl text-(--b-accent) tracking-tighter">{{ $data['extra_text_3'] }}</h2>
        @endif
        @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
        <p class="text-lg md:text-xl text-(--b-text) font-medium">{{ $data['extra_text_4'] }}</p>
        @endif
      </div>
      <div class="w-full md:w-1/3 lg:w-1/4 px-4">
        @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
        <h2 class="mb-2 font-bold text-4xl md:text-5xl text-(--b-accent) tracking-tighter">{{ $data['extra_text_5'] }}</h2>
        @endif
        @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
        <p class="text-lg md:text-xl text-(--b-text) font-medium">{{ $data['extra_text_6'] }}</p>
        @endif
      </div>
    </div>
  </div>
</div>
