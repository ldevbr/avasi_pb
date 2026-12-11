<div class="overflow-x-clip">
  <div class="pb-24 mb-24 border-b border-(--b-text)/20">
    <div class="container px-4 mx-auto">
      <div class="text-center">
        <div class="inline-flex items-center px-5 py-2 bg-(--b-heading) rounded-full mb-8 text-(--b-background)">
          <span class="block w-2 h-2 mr-2 rounded-full bg-(--b-accent)"></span>
          @if ($elements['badge'] && filled($data['badge']))
          <span class="uppercase text-sm font-medium tracking-tight">{{ $data['badge'] }}</span>
          @endif
        </div>
        <h1 class="text-6xl sm:text-7xl xl:text-8xl font-heading font-semibold text-(--b-heading) mb-10">{{ $data['title'] }}</h1>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="text-lg text-(--b-heading)">{{ $data['subtitle'] }}</p>
        @endif
      </div>
    </div>
  </div>
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap justify-center -mx-4 -mb-16">
      @if ($elements['stats'] && filled($data['stats']))
      @foreach ($data['stats'] as $item)
      <div class="w-full md:w-1/2 lg:w-1/3 2xl:w-1/5 px-4 mb-16 md:border-r border-(--b-text)/20">
        <div class="max-w-2xs mx-auto px-6">
          <div class="flex items-center justify-center w-20 h-20 mb-8 rounded-full border border-(--b-text)/20 text-3xl font-medium text-(--b-heading)">{{ $item['value'] }}</div>
          <p class="text-xl text-(--b-heading)">{{ $item['label'] }}</p>
        </div>
      </div>
      @endforeach
      @endif
      @if ($elements['stats_2'] && filled($data['stats_2']))
      @foreach ($data['stats_2'] as $item)
      <div class="w-full md:w-1/2 lg:w-1/3 2xl:w-1/5 px-4 mb-16 lg:border-r border-(--b-text)/20">
        <div class="max-w-2xs mx-auto px-6">
          <div class="flex items-center justify-center w-20 h-20 mb-8 rounded-full border border-(--b-text)/20 font-medium text-(--b-heading)">{{ $item['title'] }}</div>
          <p class="text-xl text-(--b-heading)">{{ $item['text'] }}</p>
        </div>
      </div>
      @endforeach
      @endif
      </div>
  </div>
</div>
