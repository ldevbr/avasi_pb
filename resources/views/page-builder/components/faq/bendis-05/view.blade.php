<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="max-w-3xl mx-auto mb-16 text-center">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="text-(--b-accent) uppercase font-semibold tracking-widest">{{ $data['badge'] }}</span>
      @endif
      <h2 class="mt-6 text-4xl font-bold font-heading text-(--b-accent)">{{ $data['title'] }}</h2>
    </div>
    <div class="flex flex-wrap -m-4">
      @foreach ($data['questions'] as $item)
      <div class="w-full md:w-1/2 lg:w-1/3 p-4">
        <div class="relative p-10 bg-(--b-background)">
          <span class="absolute top-0 left-0 flex w-20 h-12 pl-6 items-center clip-path-right-top bg-(--b-accent)/10">
            <svg class="-ml-1 text-(--b-accent) h-6 w-6" viewbox="0 0 26 26" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
              <path d="M13 -0.043335L0 12.7833L13 25.61L26 12.7833L13 -0.043335ZM3.06377 12.7833L13 2.97959L17.2022 7.12581L15.6702 8.63743L13 6.00348L6.12852 12.7833L8.79775 15.4179L7.2657 16.9296L3.06377 12.7833ZM16.8087 12.7833L13 16.5422L9.1923 12.7833L13 9.0264L16.8087 12.7833ZM8.79775 18.4412L10.3298 16.9296L13 19.5632L19.8725 12.7833L17.2022 10.1487L18.7343 8.63711L22.9362 12.7833L13 22.5871L8.79775 18.4412Z"></path>
            </svg>
          </span>
          <h3 class="mt-6 mb-2 text-lg font-semibold font-heading text-(--b-accent)">{{ $item['question'] }}</h3>
          <ul class="list-inside list-disc text-(--b-text)">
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
