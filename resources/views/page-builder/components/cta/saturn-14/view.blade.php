<div class="relative overflow-hidden overflow-x-clip">
  <div class="relative container px-4 mx-auto">
    <div class="max-w-7xl mx-auto">
      <div class="flex flex-wrap -mx-4 items-center">
        <div class="w-full lg:w-1/2 xl:w-2/3 px-4 mb-20 lg:mb-0">
          <div class="max-w-2xl">
            <h1 class="font-heading text-4xl sm:text-6xl font-bold text-(--b-heading) mb-10">{{ $data['title'] }}</h1>
            @if ($elements['items'] && filled($data['items']))
            <ul class="mb-10">
              @foreach ($data['items'] as $item)
              <li class="flex mb-4 items-center">
                <div class="flex shrink-0 mr-3 items-center justify-center w-6 h-6 bg-(--b-accent) rounded-full">
                  <svg width="12" height="9" viewbox="0 0 12 9" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M10.6666 1.5L4.24992 7.91667L1.33325 5" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                  </svg>
                </div>
                <span class="text-(--b-text)">{{ $item['text'] }}</span>
              </li>
              @endforeach
              </ul>
            @endif
            <div class="sm:flex items-center">
              @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn relative group inline-block w-full sm:w-auto mb-3 sm:mb-0 sm:mr-4 py-4 px-6 text-center font-semibold overflow-hidden'])
              @if ($elements['secondary_button'])
              @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary inline-flex w-full sm:w-auto py-4 px-6 items-center justify-center font-semibold border'])
              @endif
            </div>
          </div>
        </div>
        @if ($elements['items_2'] && filled($data['items_2']))
        <div class="w-full lg:w-1/2 xl:w-1/3 px-4">
          <div class="flex flex-wrap -mx-4 -mb-10 justify-between lg:block lg:max-w-xs lg:ml-auto">
            @foreach ($data['items_2'] as $item)
            <div class="w-full sm:w-1/2 lg:w-full px-4 mb-10">
              <div class="max-w-xs">
                <div class="flex w-14 h-14 mb-6 items-center justify-center bg-(--b-accent)/10 rounded-full">
                  @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'w-full', 'placeholderClass' => 'w-full aspect-[4/3]'])
                </div>
                <h5 class="text-xl font-semibold text-(--b-heading) mb-2">{{ $item['title'] }}</h5>
                <p class="text-(--b-text)">{{ $item['text'] }}</p>
              </div>
            </div>
            @endforeach
            </div>
        </div>
        @endif
      </div>
    </div>
  </div>
</div>
