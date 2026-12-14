<div class="relative overflow-hidden overflow-x-clip">
  <div class="pb-container mb-12">
    <h2 class="pb-title mb-24 text-center text-(--b-heading)">{{ $data['title'] }}</h2>
    <div class="flex flex-wrap -m-8 max-w-4xl mx-auto">
      @foreach ($data['benefits'] as $item)
      <div class="w-full md:w-1/2 p-8 border-b md:border-r border-(--b-text)/20"><span class="group">
          </span><div class="flex flex-wrap -m-4"><span class="group">
            <div class="w-auto p-4"></div>
            </span><div class="flex-1 p-4"><div class="group">
              <h3 class="pb-heading mb-5 text-(--b-heading) group-hover:underline">{{ $item['title'] }}</h3>
              <p class="mb-5 text-(--b-text)">{{ $item['text'] }}</p></div><div class="group inline-block font-heading font-medium text-(--b-heading) hover:text-(--b-heading) text-base overflow-hidden">
                <p class="mb-1">{{ $item['extra_text'] }}</p>
                <div class="w-full transform -translate-x-0 group-hover:translate-x-full h-px bg-(--b-heading) transition ease-in-out duration-500 text-(--b-background)"></div></div>
            </div>
          </div></div>
      @endforeach
      </div>
  </div>
</div>
