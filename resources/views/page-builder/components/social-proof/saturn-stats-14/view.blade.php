<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="pb-container max-w-lg">
      <div class="flex flex-wrap -mx-4 items-center">
        <div class="w-full lg:w-1/2 px-4 mb-16 lg:mb-0">
          <div>
            @if ($elements['badge'] && filled($data['badge']))
            <span class="pb-eyebrow inline-block py-1 px-3 mb-5 text-(--b-accent) bg-(--b-accent)/10 rounded-full">{{ $data['badge'] }}</span>
            @endif
            <h1 class="pb-title text-(--b-heading)">{{ $data['title'] }}</h1>
          </div>
        </div>
        @if ($elements['stats'] && filled($data['stats']))
        <div class="w-full lg:w-1/2 px-4">
          <div class="max-w-md lg:ml-auto">
            <div class="flex flex-wrap items-center justify-between -mx-4">
              @foreach ($data['stats'] as $item)
              <div class="w-full sm:w-auto mb-12 sm:mb-0 text-center px-4">
                <div class="flex mx-auto mb-5 items-center justify-center w-20 h-20 rounded-full bg-(--b-accent)/10">
                  @include('page-builder.partials.image', ['image' => $item['image'], 'role' => 'photo', 'frame' => 'w-full aspect-[4/3] max-h-[40rem]'])
                </div>
                <div>
                  <h5 class="pb-stat mb-2 text-(--b-heading)">{{ $item['value'] }}</h5>
                  <span class="text-(--b-text)">{{ $item['label'] }}</span>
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
</div>
