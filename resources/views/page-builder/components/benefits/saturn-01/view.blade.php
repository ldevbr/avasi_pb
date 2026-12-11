<div class="relative overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="max-w-3xl mx-auto text-center">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="inline-block py-1 px-3 mb-4 text-xs font-semibold text-(--b-accent) bg-(--b-accent)/10 rounded-full">{{ $data['badge'] }}</span>
      @endif
      <h1 class="font-heading text-5xl sm:text-6xl md:text-7xl font-bold text-(--b-heading) mb-24">{{ $data['title'] }}</h1>
    </div>
    <div class="max-w-7xl mx-auto">
      <div class="flex flex-wrap -mx-4 items-center">
        @foreach ($data['benefits'] as $item)
        <div class="w-full lg:w-2/5 xl:w-auto px-4 lg:pb-10 mb-16 lg:mb-0">
          <div class="mx-auto max-w-sm">
            <div class="flex items-center pb-12 mb-12 border-b border-(--b-text)/20">
              <div class="flex shrink-0 w-15 h-15 mr-6 items-center justify-center bg-(--b-accent)/10 rounded-full">
                @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'w-full', 'placeholderClass' => 'w-full aspect-[4/3]'])
              </div>
              <div>
                <h3 class="text-xl font-semibold text-(--b-heading)">{{ $item['title'] }}</h3>
                <span class="text-sm text-(--b-text)">{{ $item['text'] }}</span>
              </div>
            </div>
            <div class="flex items-center pb-12 mb-12 border-b border-(--b-text)/20">
              <div class="flex shrink-0 w-15 h-15 mr-6 items-center justify-center bg-(--b-accent)/10 rounded-full">
                @include('page-builder.partials.image', ['image' => $item['image_2'], 'class' => 'w-full', 'placeholderClass' => 'w-full aspect-[4/3]'])
              </div>
              <div>
                <h3 class="text-xl font-semibold text-(--b-heading)">{{ $item['extra_text'] }}</h3>
                <span class="text-sm text-(--b-text)">{{ $item['extra_text_2'] }}</span>
              </div>
            </div>
            <div class="flex items-center">
              <div class="flex shrink-0 w-15 h-15 mr-6 items-center justify-center bg-(--b-surface) rounded-full">
                @include('page-builder.partials.image', ['image' => $item['image_3'], 'class' => 'w-full', 'placeholderClass' => 'w-full aspect-[4/3]'])
              </div>
              <div>
                <h3 class="text-xl font-semibold text-(--b-heading)">{{ $item['extra_text_3'] }}</h3>
                <span class="text-sm text-(--b-text)">{{ $item['extra_text_4'] }}</span>
              </div>
            </div>
          </div>
        </div>
        @endforeach
        @if ($elements['image'])
        <div class="w-full lg:w-1/5 xl:w-auto mx-auto px-4 xl:-mr-10 mb-16 lg:mb-0">
          @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'block h-80 md:h-100 lg:h-auto xl:h-150 mx-auto', 'placeholderClass' => 'block h-80 md:h-100 lg:h-auto xl:h-150 mx-auto w-full'])
        </div>
        @endif
        </div>
    </div>
  </div>
</div>
