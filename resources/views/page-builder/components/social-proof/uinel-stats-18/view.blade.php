  @if ($elements['items'] && filled($data['items']))
  <div class="overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-wrap -mx-4 md:-mx-6 xl:-mx-8">
      @foreach ($data['items'] as $item)
      <div class="w-full sm:w-1/2 lg:w-1/3 px-4 md:px-6 xl:px-8 mb-16">
        <div class="pb-card relative bg-(--b-surface)">
          <div class="px-4 pb-12">
            <div class="pb-card relative -mt-24 px-4 md:px-9 pb-6 pt-16 mb-8 text-center bg-(--b-background) shadow-2xl">
              <h2 class="pb-heading text-(--b-heading)">{{ $item['title'] }}</h2>
              <p class="mb-10 text-(--b-text)">{{ $item['text'] }}</p>
              <div class="flex flex-wrap justify-center mb-10">
                <p class="text-sm">{{ $item['extra_text'] }}</p>
              </div>
              <div class="flex flex-wrap -mx-1 mb-10">
                @foreach ($pb->lines($item['features']) as $line)
                <div class="w-full xl:w-1/3 p-1">
                  <div class="py-1 px-1 leading-7 text-(--b-accent) font-bold tracking-tight border border-(--b-text)/20 hover:border-(--b-text)/20 cursor-pointer rounded-full">{{ $line }}</div>
                </div>
                @endforeach
                </div>
              @include('page-builder.partials.button', ['button' => $item['button'], 'class' => 'pb-btn w-full'])
            </div>
            <p class="mb-5 text-center text-(--b-text)">{{ $item['extra_text_2'] }}</p>
            <div class="flex flex-wrap justify-center">
              <span class="inline-block p-3 mr-5 bg-(--b-accent) hover:bg-(--b-accent) rounded-full">
                @include('page-builder.partials.image', ['image' => $item['image'], 'role' => 'photo', 'frame' => 'w-full aspect-[4/3] max-h-[40rem]'])
              </span>
              <span class="inline-block p-3 mr-5 bg-(--b-accent) hover:bg-(--b-accent) rounded-full">
                @include('page-builder.partials.image', ['image' => $item['image_2'], 'role' => 'photo', 'frame' => 'w-full aspect-[4/3] max-h-[40rem]'])
              </span>
              <span class="inline-block p-3 bg-(--b-accent) hover:bg-(--b-accent) rounded-full">
                @include('page-builder.partials.image', ['image' => $item['image_3'], 'role' => 'photo', 'frame' => 'w-full aspect-[4/3] max-h-[40rem]'])
              </span>
            </div>
          </div>
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
  @endif
