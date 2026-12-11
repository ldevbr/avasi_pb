<div class="overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="flex flex-wrap -mx-4">
      <div class="w-full lg:w-1/3 p-4">
        <div class="bg-(--b-accent) h-1 mb-10"></div>
        <h2 class="text-(--b-heading) text-4xl font-bold font-heading mb-3">{{ $data['title'] }}</h2>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="text-(--b-heading)">{{ $data['subtitle'] }}</p>
        @endif
      </div>
      <div class="w-full lg:w-1/3 p-4">
        <div class="bg-(--b-accent) h-1 mb-10"></div>
        @if ($elements['extra_text'] && filled($data['extra_text']))
        <h2 class="text-(--b-heading) text-4xl font-bold font-heading mb-3">{{ $data['extra_text'] }}</h2>
        @endif
        @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
        <p class="text-(--b-heading)">{{ $data['extra_text_2'] }}</p>
        @endif
      </div>
      <div class="w-full lg:w-1/3 p-4">
        <div class="bg-(--b-accent) h-1 mb-10"></div>
        @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
        <h2 class="text-(--b-heading) text-4xl font-bold font-heading mb-3">{{ $data['extra_text_3'] }}</h2>
        @endif
        @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
        <p class="text-(--b-heading)">{{ $data['extra_text_4'] }}</p>
        @endif
      </div>
    </div>
  </div>
</div>
