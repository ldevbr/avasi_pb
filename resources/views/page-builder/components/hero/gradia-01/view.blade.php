<div class="overflow-hidden overflow-x-clip relative">
  @if ($elements['background'] && ($backgroundUrl = $pb->image($data['background'])))
  <img src="{{ $backgroundUrl }}" alt="" class="absolute inset-0 size-full object-cover" aria-hidden="true">
  <div class="absolute inset-0 bg-(--b-background)/60" aria-hidden="true"></div>
  @endif
  <div class="container mx-auto px-4 relative">
    <div class="flex flex-wrap justify-between -m-6">
      <div class="w-full lg:w-5/12 xl:w-1/2 p-6">
        @if ($elements['badge'] && filled($data['badge']))
        <p class="mb-5 font-heading text-(--b-text) font-medium text-xl">{{ $data['badge'] }}</p>
        @endif
        <h1 class="mb-14 font-heading text-7xl md:text-9xl xl:text-9xl text-(--b-heading) font-bold">{{ $data['title'] }}</h1>
        <div class="flex flex-wrap -m-3 mb-20">
          <div class="w-full lg:w-auto p-3">
            @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary font-heading w-full px-6 py-4 text-base'])
          </div>
          @if ($elements['secondary_button'])
          <div class="w-full lg:w-auto p-3">
            @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary font-heading w-full px-6 py-4 text-base bg-transparent border'])
          </div>
          @endif
        </div>
        <div class="lg:max-w-md">
          <div class="flex flex-wrap -m-3">
            @if ($elements['image'])
            <div class="w-auto p-3">@include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'w-14 h-14', 'placeholderClass' => 'w-14 h-14'])</div>
            @endif
            @if ($elements['items'] && filled($data['items']))
            <div class="flex-1 p-3">
              @foreach ($data['items'] as $item)
              <p class="mb-4 text-(--b-text) text-base">{{ $item['text'] }}</p>
              @endforeach
              </div>
            @endif
          </div>
        </div>
      </div>
      <div class="w-full lg:w-7/12 xl:w-1/2 p-6">
        <div class="max-w-max mx-auto">
          <div class="flex flex-wrap justify-center -m-3 mb-3">
            <div class="w-full p-3">
              <div class="mx-auto w-64 p-3 bg-(--b-heading) transform hover:-translate-y-3 transition ease-out duration-1000 rounded-2xl text-(--b-background)">
                <div class="flex flex-wrap -m-2">
                  <div class="w-auto p-2"></div>
                  <div class="w-auto p-2">
                    @if ($elements['items_3'] && filled($data['items_3']))
                    @foreach ($data['items_3'] as $item)
                    <p class="font-heading text-base text-(--b-background)">{{ $item['text'] }}</p>
                    @endforeach
                    @endif
                    <div class="flex items-center px-2 py-1 bg-(--b-heading) rounded-full text-(--b-background)">
                      <svg class="mr-1" width="13" height="13" viewbox="0 0 13 13" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M9.56413 9.02246C9.19416 9.39243 8.5298 10.0568 7.91404 10.6726C7.13299 11.4536 5.867 11.4536 5.08595 10.6725C4.4823 10.0689 3.82786 9.41446 3.43587 9.02246C1.7436 7.33019 1.7436 4.58648 3.43587 2.8942C5.12814 1.20193 7.87185 1.20193 9.56413 2.8942C11.2564 4.58648 11.2564 7.33019 9.56413 9.02246Z" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path d="M8.125 5.95833C8.125 6.8558 7.39746 7.58333 6.5 7.58333C5.60253 7.58333 4.875 6.8558 4.875 5.95833C4.875 5.06087 5.60253 4.33333 6.5 4.33333C7.39746 4.33333 8.125 5.06087 8.125 5.95833Z" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"></path>
                      </svg>
                      @if ($elements['note'] && filled($data['note']))
                      <p class="text-xs text-(--b-background) font-medium">{{ $data['note'] }}</p>
                      @endif
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          @if ($elements['items_2'] && filled($data['items_2']))
          @foreach ($data['items_2'] as $item)
          <div class="flex flex-wrap justify-center max-w-max -m-3 mb-3">
            <div class="w-full sm:w-1/2 p-3">
              <div class="mx-auto w-64 p-3 bg-(--b-heading) transform hover:-translate-y-3 transition ease-out duration-1000 rounded-2xl text-(--b-background)">
                <div class="flex flex-wrap -m-2">
                  <div class="w-auto p-2"></div>
                  <div class="w-auto p-2">
                    <p class="font-heading text-base text-(--b-background)">{{ $item['title'] }}</p>
                    <p class="mb-2 text-sm text-(--b-background)">{{ $item['text'] }}</p>
                    <div class="flex items-center px-2 py-1 bg-(--b-heading) rounded-full text-(--b-background)">
                      <svg class="mr-1" width="13" height="13" viewbox="0 0 13 13" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M9.56413 9.02246C9.19416 9.39243 8.5298 10.0568 7.91404 10.6726C7.13299 11.4536 5.867 11.4536 5.08595 10.6725C4.4823 10.0689 3.82786 9.41446 3.43587 9.02246C1.7436 7.33019 1.7436 4.58648 3.43587 2.8942C5.12814 1.20193 7.87185 1.20193 9.56413 2.8942C11.2564 4.58648 11.2564 7.33019 9.56413 9.02246Z" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path d="M8.125 5.95833C8.125 6.8558 7.39746 7.58333 6.5 7.58333C5.60253 7.58333 4.875 6.8558 4.875 5.95833C4.875 5.06087 5.60253 4.33333 6.5 4.33333C7.39746 4.33333 8.125 5.06087 8.125 5.95833Z" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"></path>
                      </svg>
                      <p class="text-xs text-(--b-background) font-medium">{{ $item['extra_text'] }}</p>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="w-full sm:w-1/2 p-3">
              <div class="mx-auto w-64 p-3 bg-(--b-heading) transform hover:-translate-y-3 transition ease-out duration-1000 rounded-2xl text-(--b-background)">
                <div class="flex flex-wrap -m-2">
                  <div class="w-auto p-2"></div>
                  <div class="w-auto p-2">
                    <p class="font-heading text-base text-(--b-background)">{{ $item['extra_text_2'] }}</p>
                    <p class="mb-2 text-sm text-(--b-background)">{{ $item['extra_text_3'] }}</p>
                    <div class="flex items-center px-2 py-1 bg-(--b-heading) rounded-full text-(--b-background)">
                      <svg class="mr-1" width="13" height="13" viewbox="0 0 13 13" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M9.56413 9.02246C9.19416 9.39243 8.5298 10.0568 7.91404 10.6726C7.13299 11.4536 5.867 11.4536 5.08595 10.6725C4.4823 10.0689 3.82786 9.41446 3.43587 9.02246C1.7436 7.33019 1.7436 4.58648 3.43587 2.8942C5.12814 1.20193 7.87185 1.20193 9.56413 2.8942C11.2564 4.58648 11.2564 7.33019 9.56413 9.02246Z" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path d="M8.125 5.95833C8.125 6.8558 7.39746 7.58333 6.5 7.58333C5.60253 7.58333 4.875 6.8558 4.875 5.95833C4.875 5.06087 5.60253 4.33333 6.5 4.33333C7.39746 4.33333 8.125 5.06087 8.125 5.95833Z" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"></path>
                      </svg>
                      <p class="text-xs text-(--b-background) font-medium">{{ $item['extra_text_4'] }}</p>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          @endforeach
          @endif
          </div>
      </div>
    </div>
  </div>
</div>
