<div class="relative overflow-hidden overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="flex flex-wrap items-center -m-6">
      <div class="w-full lg:w-1/2 p-6">
        <div class="lg:max-w-2xl">
          <h2 class="mb-9 font-heading text-6xl sm:text-7xl font-semibold text-(--b-heading)">{{ $data['title'] }}</h2>
          <ul class="mb-11">
            @foreach ($data['benefits'] as $item)
            <li class="mb-3 flex items-center font-heading font-semibold text-lg text-(--b-heading)"><span>{{ $item['title'] }}</span></li>
            @endforeach
            </ul>
          <x-pb::button :pb="$pb" :button="$data['button']" class="pb-btn font-heading flex justify-center items-center w-full lg:w-auto px-4 py-3 text-base font-medium"><x-slot:after><svg width="19" height="18" viewbox="0 0 19 18" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M11 3.75L16.25 9M16.25 9L11 14.25M16.25 9L2.75 9" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path></svg></x-slot:after></x-pb::button>
        </div>
      </div>
      <div class="w-full lg:w-1/2 p-6">
        <div class="flex flex-wrap justify-center -mx-3 mb-6">
          <div class="w-auto px-3">
            <div class="w-64 p-3 bg-(--b-background) rounded-2xl shadow-2xl transform hover:-translate-y-3 transition ease-out duration-1000">
              <div class="flex flex-wrap -m-2">
                <div class="w-auto p-2"></div>
                <div class="w-auto p-2">
                  @if ($elements['items_2'] && filled($data['items_2']))
                  @foreach ($data['items_2'] as $item)
                  <p class="font-heading text-base text-(--b-heading)">{{ $item['text'] }}</p>
                  @endforeach
                  @endif
                  <div class="flex items-center px-2 py-1 bg-(--b-surface) rounded-full">
                    <svg class="mr-1" width="13" height="13" viewbox="0 0 13 13" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M9.56413 9.02246C9.19416 9.39243 8.5298 10.0568 7.91404 10.6726C7.13299 11.4536 5.867 11.4536 5.08595 10.6725C4.4823 10.0689 3.82786 9.41446 3.43587 9.02246C1.7436 7.33019 1.7436 4.58648 3.43587 2.8942C5.12814 1.20193 7.87185 1.20193 9.56413 2.8942C11.2564 4.58648 11.2564 7.33019 9.56413 9.02246Z" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"></path>
                      <path d="M8.125 5.95833C8.125 6.8558 7.39746 7.58333 6.5 7.58333C5.60253 7.58333 4.875 6.8558 4.875 5.95833C4.875 5.06087 5.60253 4.33333 6.5 4.33333C7.39746 4.33333 8.125 5.06087 8.125 5.95833Z" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                    @if ($elements['note'] && filled($data['note']))
                    <p class="text-xs text-(--b-text) font-medium">{{ $data['note'] }}</p>
                    @endif
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        @if ($elements['items'] && filled($data['items']))
        @foreach ($data['items'] as $item)
        <div class="flex flex-wrap justify-center -mx-3 mb-6">
          <div class="w-auto px-3">
            <div class="w-64 p-3 bg-(--b-background) rounded-2xl shadow-2xl transform hover:-translate-y-3 transition ease-out duration-1000">
              <div class="flex flex-wrap -m-2">
                <div class="w-auto p-2"></div>
                <div class="w-auto p-2">
                  <p class="font-heading text-base text-(--b-heading)">{{ $item['title'] }}</p>
                  <p class="mb-2 text-sm text-(--b-text)">{{ $item['text'] }}</p>
                  <div class="flex items-center px-2 py-1 bg-(--b-surface) rounded-full">
                    <svg class="mr-1" width="13" height="13" viewbox="0 0 13 13" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M9.56413 9.02246C9.19416 9.39243 8.5298 10.0568 7.91404 10.6726C7.13299 11.4536 5.867 11.4536 5.08595 10.6725C4.4823 10.0689 3.82786 9.41446 3.43587 9.02246C1.7436 7.33019 1.7436 4.58648 3.43587 2.8942C5.12814 1.20193 7.87185 1.20193 9.56413 2.8942C11.2564 4.58648 11.2564 7.33019 9.56413 9.02246Z" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"></path>
                      <path d="M8.125 5.95833C8.125 6.8558 7.39746 7.58333 6.5 7.58333C5.60253 7.58333 4.875 6.8558 4.875 5.95833C4.875 5.06087 5.60253 4.33333 6.5 4.33333C7.39746 4.33333 8.125 5.06087 8.125 5.95833Z" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                    <p class="text-xs text-(--b-text) font-medium">{{ $item['extra_text'] }}</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="w-auto px-3">
            <div class="w-64 p-3 bg-(--b-background) rounded-2xl shadow-2xl transform hover:-translate-y-3 transition ease-out duration-1000">
              <div class="flex flex-wrap -m-2">
                <div class="w-auto p-2"></div>
                <div class="w-auto p-2">
                  <p class="font-heading text-base text-(--b-heading)">{{ $item['extra_text_2'] }}</p>
                  <p class="mb-2 text-sm text-(--b-text)">{{ $item['extra_text_3'] }}</p>
                  <div class="flex items-center px-2 py-1 bg-(--b-surface) rounded-full">
                    <svg class="mr-1" width="13" height="13" viewbox="0 0 13 13" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M9.56413 9.02246C9.19416 9.39243 8.5298 10.0568 7.91404 10.6726C7.13299 11.4536 5.867 11.4536 5.08595 10.6725C4.4823 10.0689 3.82786 9.41446 3.43587 9.02246C1.7436 7.33019 1.7436 4.58648 3.43587 2.8942C5.12814 1.20193 7.87185 1.20193 9.56413 2.8942C11.2564 4.58648 11.2564 7.33019 9.56413 9.02246Z" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"></path>
                      <path d="M8.125 5.95833C8.125 6.8558 7.39746 7.58333 6.5 7.58333C5.60253 7.58333 4.875 6.8558 4.875 5.95833C4.875 5.06087 5.60253 4.33333 6.5 4.33333C7.39746 4.33333 8.125 5.06087 8.125 5.95833Z" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                    <p class="text-xs text-(--b-text) font-medium">{{ $item['extra_text_4'] }}</p>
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
