<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="text-center mb-32">
      <div class="inline-flex items-center mb-12">
        <span class="block w-2 h-2 mr-2 rounded-full bg-(--b-accent)"></span>
        @if ($elements['badge'] && filled($data['badge']))
        <span class="uppercase text-sm text-(--b-heading) font-medium tracking-tight">{{ $data['badge'] }}</span>
        @endif
      </div>
      <h1 class="text-5xl sm:text-7xl xl:text-8xl font-heading font-semibold text-(--b-heading)">{{ $data['title'] }}</h1>
    </div>
    <div class="flex flex-wrap -mx-4">
      @foreach ($data['plans'] as $item)
      <div class="w-full xl:w-1/3 px-4 mb-8 xl:mb-0">
        <div class="max-w-md xl:max-w-none mx-auto px-8 py-24 bg-(--b-surface) rounded-4xl border-2 border-(--b-text)/20">
          <div class="max-w-2xs mx-auto text-center">
            <div class="inline-flex px-5 py-2 items-center border border-(--b-text)/20 rounded-full mb-5">
              <span class="block w-2 h-2 mr-2 rounded-full bg-(--b-accent)"></span>
              <span class="text-sm text-(--b-heading) font-medium">{{ $item['name'] }}</span>
            </div>
            <h3 class="text-xl text-(--b-heading) mb-10">{{ $item['text'] }}</h3>
            <div class="flex mb-5 justify-center items-center">{{ $item['price'] }}</div>
            <span class="block mb-14 text-(--b-heading)">{{ $item['period'] }}</span>
            <span class="group relative inline-block h-16 w-full sm:w-48 bg-(--b-heading) rounded-sm text-(--b-background)">
              <div class="absolute top-0 left-0 transform -translate-y-1 -translate-x-1 w-full h-full group-hover:translate-y-0 group-hover:translate-x-0 transition duration-300">
                <div class="flex h-full w-full items-center justify-center bg-(--b-surface) border-2 border-(--b-text)/20 rounded-sm">
                  <span class="text-base font-semibold text-(--b-heading) uppercase">{{ $item['extra_text'] }}</span>
                </div>
              </div>
            </span>
          </div>
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
