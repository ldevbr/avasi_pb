<div class="relative overflow-hidden overflow-x-clip">
  <div class="relative container mx-auto px-4">
    <div class="max-w-sm md:max-w-xl mx-auto text-center mb-18">
      <h2 class="font-heading text-4xl sm:text-5xl sm:text-6xl font-medium text-(--b-heading) tracking-tight mb-8">{{ $data['title'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="text-lg text-(--b-text)">{{ $data['subtitle'] }}</p>
      @endif
    </div>
    <div class="max-w-xl lg:max-w-none mx-auto">
      <div class="flex flex-wrap lg:flex-nowrap justify-center -mx-2">
        @if ($elements['items'] && filled($data['items']))
        @foreach ($data['items'] as $item)
        <div class="shrink-0 flex mx-2 mb-8 items-center justify-center w-62 h-27 px-6 py-4 text-center border-2 border-(--b-text)/20 rounded-full">
          <span class="text-xl sm:text-2xl font-medium text-(--b-heading)">{{ $item['text'] }}</span>
        </div>
        @endforeach
        @endif
        <div class="shrink-0 relative block mx-2 mb-8 w-27 h-27 rounded-full overflow-hidden">
        </div>
        <div class="shrink-0 relative block mx-2 mb-8 w-74 h-27 rounded-full overflow-hidden">
        </div>
        </div>
      <div class="flex flex-wrap lg:flex-nowrap justify-center -mx-2">
        <div class="shrink-0 relative block mx-2 mb-8 w-52 h-27 rounded-full overflow-hidden">
        </div>
        @if ($elements['items_2'] && filled($data['items_2']))
        @foreach ($data['items_2'] as $item)
        <div class="shrink-0 flex mx-2 mb-8 items-center justify-center w-62 h-27 px-6 py-4 text-center border-2 border-(--b-text)/20 rounded-full">
          <span class="text-xl sm:text-2xl font-medium text-(--b-heading)">{{ $item['text'] }}</span>
        </div>
        @endforeach
        @endif
        <div class="shrink-0 relative block mx-2 mb-8 w-74 h-27 rounded-full overflow-hidden">
        </div>
      </div>
      <div class="flex flex-wrap lg:flex-nowrap justify-center -mx-2">
        <div class="shrink-0 relative block mx-2 mb-8 w-27 h-27 rounded-full overflow-hidden">
        </div>
        @if ($elements['extra_text'] && filled($data['extra_text']))
        <div class="shrink-0 flex mx-2 mb-8 items-center justify-center w-62 h-27 px-6 py-4 text-center border-2 border-(--b-text)/20 rounded-full">
          <span class="text-xl sm:text-2xl font-medium text-(--b-heading)">{{ $data['extra_text'] }}</span>
        </div>
        @endif
        <div class="shrink-0 relative block mx-2 mb-8 w-74 h-27 rounded-full overflow-hidden">
        </div>
      </div>
    </div>
  </div>
</div>
