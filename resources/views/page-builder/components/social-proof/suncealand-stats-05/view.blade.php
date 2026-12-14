<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-wrap -mx-4">
      <div class="w-full xl:w-1/2 px-4 mb-20 xl:mb-0">
        <div class="max-w-md mx-auto">
          <div class="inline-flex items-center px-5 py-2 bg-(--b-heading) rounded-full mb-8 text-(--b-background)">
            <span class="block w-2 h-2 mr-2 rounded-full bg-(--b-accent)"></span>
            @if ($elements['badge'] && filled($data['badge']))
            <span class="pb-eyebrow">{{ $data['badge'] }}</span>
            @endif
          </div>
          <h1 class="pb-title text-(--b-heading) mb-10">{{ $data['title'] }}</h1>
          @if ($elements['items'] && filled($data['items']))
          <div class="max-w-sm mb-18">
            @foreach ($data['items'] as $item)
            <p class="text-(--b-heading) mb-10">{{ $item['text'] }}</p>
            @endforeach
            </div>
          @endif
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <div class="pb-card group relative inline-block h-16 w-full sm:w-48 bg-(--b-heading) text-(--b-background)">
            <div class="absolute top-0 left-0 transform -translate-y-1 -translate-x-1 w-full h-full group-hover:translate-y-0 group-hover:translate-x-0 transition duration-300">
              <div class="pb-card flex h-full w-full items-center justify-center bg-(--b-accent) border-2 border-(--b-button-text)/20">
                <span class="pb-lead uppercase">{{ $data['subtitle'] }}</span>
              </div>
            </div>
          </div>
          @endif
        </div>
      </div>
      @if ($elements['items_2'] && filled($data['items_2']))
      <div class="w-full xl:w-1/2 px-4">
        <div class="max-w-2xl mx-auto">
          <div class="flex flex-wrap -mx-4 -mb-8">
            @foreach ($data['items_2'] as $item)
            <div class="w-full sm:w-1/2 px-4 mb-8">
              <div class="pb-card h-full px-8 py-14 sm:px-14 bg-(--b-accent)/20 border-2 border-(--b-button-text)/20">
                <h4 class="pb-heading text-(--b-button-text) mb-8">{{ $loop->iteration }}</h4>
                <p class="text-(--b-button-text)">{{ $item['text'] }}</p>
              </div>
            </div>
            @endforeach
            </div>
        </div>
      </div>
      @endif
    </div>
  </div>
</div>
