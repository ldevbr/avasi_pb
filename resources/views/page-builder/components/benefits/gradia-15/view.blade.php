<div class="relative overflow-hidden overflow-x-clip">
  <div class="container mx-auto px-4 mb-12">
    <h2 class="mb-24 font-heading font-semibold text-center text-5xl sm:text-6xl text-(--b-heading)">{{ $data['title'] }}</h2>
    <div class="flex flex-wrap -m-8 max-w-4xl mx-auto">
      @foreach ($data['benefits'] as $item)
      <div class="w-full md:w-1/2 p-8 border-b md:border-r border-(--b-text)/20"><span class="group">
          </span><div class="flex flex-wrap -m-4"><span class="group">
            <div class="w-auto p-4"></div>
            </span><div class="flex-1 p-4"><span class="group">
              <h3 class="mb-5 font-heading font-bold text-(--b-heading) text-lg group-hover:underline">{{ $item['title'] }}</h3>
              <p class="mb-5 text-(--b-text) text-base">{{ $item['text'] }}</p></span><span class="group inline-block font-heading font-medium text-(--b-heading) hover:text-(--b-heading) text-base overflow-hidden">
                <p class="mb-1">{{ $item['extra_text'] }}</p>
                <div class="w-full transform -translate-x-0 group-hover:translate-x-full h-px bg-(--b-heading) transition ease-in-out duration-500 text-(--b-background)"></div></span>
            </div>
          </div></div>
      @endforeach
      </div>
  </div>
</div>
