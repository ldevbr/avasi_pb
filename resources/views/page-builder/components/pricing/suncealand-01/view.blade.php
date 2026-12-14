<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="text-center mb-32">
      <div class="inline-flex items-center mb-12">
        <span class="block w-2 h-2 mr-2 rounded-full bg-(--b-accent)"></span>
        @if ($elements['badge'] && filled($data['badge']))
        <span class="pb-eyebrow text-(--b-heading)">{{ $data['badge'] }}</span>
        @endif
      </div>
      <h1 class="pb-title text-(--b-heading)">{{ $data['title'] }}</h1>
    </div>
    <div class="flex flex-wrap -mx-4">
      @foreach ($data['plans'] as $item)
      <div class="w-full xl:w-1/3 px-4 mb-8 xl:mb-0">
        <div class="pb-card max-w-md xl:max-w-none mx-auto px-8 py-24 bg-(--b-surface) border-2 border-(--b-text)/20">
          <div class="max-w-2xs mx-auto text-center">
            <div class="inline-flex px-5 py-2 items-center border border-(--b-text)/20 rounded-full mb-5">
              <span class="block w-2 h-2 mr-2 rounded-full bg-(--b-accent)"></span>
              <span class="pb-heading text-(--b-heading)">{{ $item['name'] }}</span>
            </div>
            <h3 class="text-(--b-heading) mb-10">{{ $item['text'] }}</h3>
            <div class="pb-price flex mb-5 justify-center items-center">{{ $item['price'] }}</div>
            <span class="block mb-14 text-(--b-heading)">{{ $item['period'] }}</span>
            <div class="pb-card group relative inline-block h-16 w-full sm:w-48 bg-(--b-heading) text-(--b-background)">
              <div class="absolute top-0 left-0 transform -translate-y-1 -translate-x-1 w-full h-full group-hover:translate-y-0 group-hover:translate-x-0 transition duration-300">
                <div class="pb-card flex h-full w-full items-center justify-center bg-(--b-surface) border-2 border-(--b-text)/20">
                  <span class="text-(--b-heading) uppercase">{{ $item['extra_text'] }}</span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
