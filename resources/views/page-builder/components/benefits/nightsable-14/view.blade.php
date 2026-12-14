<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="mb-20 md:max-w-4xl text-center mx-auto">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="pb-eyebrow inline-block mb-4 text-(--b-accent)">{{ $data['badge'] }}</span>
      @endif
      <h2 class="pb-title text-(--b-heading)">{{ $data['title'] }}</h2>
    </div>
    <div class="flex flex-wrap -m-8">
      <div class="w-full md:w-1/2 p-8">
        <div class="flex flex-wrap -m-1.5">
          @foreach ($data['benefits'] as $item)
          <div class="w-full p-1.5">
            <div class="md:max-w-md">
              <div class="px-10 py-12 cursor-pointer rounded-4xl">
                <h3 class="pb-heading mb-6 text-(--b-heading)">{{ $item['title'] }}</h3>
                <p class="text-(--b-heading)/60">{{ $item['text'] }}</p>
              </div>
            </div>
          </div>
          @endforeach
          </div>
      </div>
      @if ($elements['images'] && filled($data['images']))
      <div class="w-full md:w-1/2 p-8">
        @foreach ($data['images'] as $item)
        @include('page-builder.partials.image', ['image' => $item['image'], 'role' => 'photo', 'frame' => 'mx-auto md:mr-0 w-full aspect-[4/3] max-h-[40rem]'])
        @endforeach
        </div>
      @endif
    </div>
  </div>
</div>
