<div class="relative overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-wrap -m-5">
      @if ($elements['stats'] && filled($data['stats']))
      @foreach ($data['stats'] as $item)
      <div class="w-full md:w-1/2 xl:w-1/4 p-5">
        <div class="pb-card p-7 bg-(--b-background)">
          <h2 class="pb-stat mb-4 text-(--b-heading)">{{ $item['value'] }}</h2>
          <p class="mb-10 text-(--b-text)">{{ $item['label'] }}</p><div class="group inline-block font-heading font-medium text-(--b-heading) hover:text-(--b-heading) text-base overflow-hidden">
            <p class="mb-1">{{ $item['extra_text'] }}</p>
            <div class="w-full transform -translate-x-0 group-hover:translate-x-full h-px transition ease-in-out duration-500"></div></div>
        </div>
      </div>
      @endforeach
      @endif
      <div class="w-full md:w-1/2 xl:w-1/4 p-5">
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <h2 class="pb-lead mb-4 text-(--b-heading)">{{ $data['subtitle'] }}</h2>
        @endif
        @if ($elements['extra_text'] && filled($data['extra_text']))
        <p class="mb-7 text-(--b-text)">{{ $data['extra_text'] }}</p>
        @endif
        @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
        <div class="pb-card group p-0.5 mb-8 font-heading block w-full md:w-auto text-base text-(--b-heading) font-bold bg-(--b-background) hover:bg-(--b-surface) overflow-hidden">
          <div class="pb-card relative py-3.5 px-7 bg-(--b-background)">
            <p class="relative z-10">{{ $data['extra_text_2'] }}</p>
          </div>
        </div>
        @endif
      </div>
    </div>
  </div>
</div>
