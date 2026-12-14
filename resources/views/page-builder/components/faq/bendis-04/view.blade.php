<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="max-w-3xl mx-auto mb-16 text-center">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="pb-eyebrow text-(--b-accent)">{{ $data['badge'] }}</span>
      @endif
      <h2 class="pb-title mt-6 text-(--b-heading)">{{ $data['title'] }}</h2>
    </div>
    <div class="flex flex-wrap -m-4">
      @foreach ($data['questions'] as $item)
      <div class="w-full md:w-1/2 lg:w-1/3 p-4">
        <div class="relative p-10 bg-(--b-heading)/10">
          <span class="absolute top-0 left-0 flex w-20 h-12 pl-6 items-center bg-(--b-heading)/10">
            <svg class="-ml-1 h-6 w-6 text-(--b-accent)" viewbox="0 0 26 26" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
              <path d="M13 -0.0432129L0 12.7835L13 25.6101L26 12.7835L13 -0.0432129ZM3.06377 12.7835L13 2.97971L17.2022 7.12593L15.6702 8.63755L13 6.0036L6.12852 12.7835L8.79775 15.4181L7.2657 16.9297L3.06377 12.7835ZM16.8087 12.7835L13 16.5423L9.1923 12.7835L13 9.02652L16.8087 12.7835ZM8.79775 18.4413L10.3298 16.9297L13 19.5633L19.8725 12.7835L17.2022 10.1489L18.7343 8.63723L22.9362 12.7835L13 22.5872L8.79775 18.4413Z"></path>
            </svg>
          </span>
          <h3 class="pb-heading mt-6 mb-2 text-(--b-heading)">{{ $item['question'] }}</h3>
          <ul class="list-inside list-disc text-(--b-accent)">
            @foreach ($pb->lines($item['features']) as $line)
            <li class="mb-2">{{ $line }}</li>
            @endforeach
            </ul>
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
