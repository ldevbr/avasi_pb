<div class="relative overflow-hidden overflow-x-clip">
  <div class="relative container px-4 mx-auto">
    <div class="max-w-7xl mx-auto">
      <div class="flex flex-wrap -mx-4 items-center mb-16">
        <div class="w-full lg:w-2/3 px-4 mb-12 lg:mb-0">
          @if ($elements['badge'] && filled($data['badge']))
          <span class="inline-block py-1 px-3 mb-4 text-xs font-semibold text-(--b-accent) bg-(--b-accent)/10 rounded-full">{{ $data['badge'] }}</span>
          @endif
          <h1 class="font-heading text-4xl sm:text-6xl font-bold text-(--b-heading) mb-4">{{ $data['title'] }}</h1>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="text-(--b-text)">{{ $data['subtitle'] }}</p>
          @endif
        </div>
        <div class="w-full lg:w-1/3 px-4">
          <div class="flex items-center justify-end">
            <span class="inline-flex w-14 h-14 items-center justify-center rounded-full bg-(--b-accent)/10 hover:bg-(--b-accent)/10 text-(--b-accent) transition duration-200">
              <svg width="12" height="14" viewbox="0 0 12 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M11.92 6.62C11.8724 6.49725 11.801 6.38511 11.71 6.29L6.71 1.29C6.61676 1.19676 6.50607 1.1228 6.38425 1.07234C6.26243 1.02188 6.13186 0.995911 6 0.995911C5.7337 0.995911 5.4783 1.1017 5.29 1.29C5.19676 1.38324 5.1228 1.49393 5.07234 1.61575C5.02188 1.73758 4.99591 1.86814 4.99591 2C4.99591 2.2663 5.1017 2.5217 5.29 2.71L8.59 6H1C0.734784 6 0.48043 6.10536 0.292893 6.2929C0.105357 6.48043 0 6.73479 0 7C0 7.26522 0.105357 7.51957 0.292893 7.70711C0.48043 7.89465 0.734784 8 1 8H8.59L5.29 11.29C5.19627 11.383 5.12188 11.4936 5.07111 11.6154C5.02034 11.7373 4.9942 11.868 4.9942 12C4.9942 12.132 5.02034 12.2627 5.07111 12.3846C5.12188 12.5064 5.19627 12.617 5.29 12.71C5.38296 12.8037 5.49356 12.8781 5.61542 12.9289C5.73728 12.9797 5.86799 13.0058 6 13.0058C6.13201 13.0058 6.26272 12.9797 6.38458 12.9289C6.50644 12.8781 6.61704 12.8037 6.71 12.71L11.71 7.71C11.801 7.6149 11.8724 7.50275 11.92 7.38C12.02 7.13654 12.02 6.86346 11.92 6.62Z" fill="currentColor"></path>
              </svg>
            </span>
          </div>
        </div>
      </div>
      <div class="overflow-hidden">
        <div class="flex -m-5 overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
          @foreach ($data['testimonials'] as $item)
          <div class="shrink-0 h-full w-full p-5 snap-start">
                <div class="flex flex-wrap -mx-4">
                  <div class="w-full lg:w-1/3 px-4 mb-8 lg:mb-0">
                    <div class="flex flex-col justify-between h-full max-w-md mx-auto lg:max-w-none bg-(--b-background) rounded-3xl shadow-lg overflow-hidden">
                      <div class="p-6">
                        <div class="flex mb-4 items-center">
                          @include('page-builder.partials.image', ['image' => $item['avatar'], 'class' => 'block mr-1.5', 'placeholderClass' => 'block mr-1.5 size-10 rounded-full'])
                          @include('page-builder.partials.image', ['image' => $item['avatar_2'], 'class' => 'block mr-1.5', 'placeholderClass' => 'block mr-1.5 size-10 rounded-full'])
                          @include('page-builder.partials.image', ['image' => $item['avatar_3'], 'class' => 'block mr-1.5', 'placeholderClass' => 'block mr-1.5 size-10 rounded-full'])
                          @include('page-builder.partials.image', ['image' => $item['avatar_4'], 'class' => 'block mr-1.5', 'placeholderClass' => 'block mr-1.5 size-10 rounded-full'])
                          @include('page-builder.partials.image', ['image' => $item['avatar_5'], 'class' => 'block', 'placeholderClass' => 'block size-10 rounded-full'])
                        </div>
                        <p class="text-lg text-(--b-heading)">{{ $item['name'] }}</p>
                      </div>
                      <div class="px-8 py-4 bg-(--b-accent)">
                        <div class="flex items-center">
                          @include('page-builder.partials.image', ['image' => $item['avatar_6'], 'class' => 'block w-15 h-15 rounded-full', 'placeholderClass' => 'block w-15 h-15 rounded-full size-10'])
                          <div class="ml-5">
                            <span class="block text-xl text-(--b-button-text) font-semibold leading-none">{{ $item['role'] }}</span>
                            <span class="block text-sm text-(--b-button-text)">{{ $item['text'] }}</span>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="w-full lg:w-1/3 px-4 mb-8 lg:mb-0">
                    <div class="flex flex-col justify-between h-full max-w-md mx-auto lg:max-w-none bg-(--b-background) rounded-3xl shadow-lg overflow-hidden">
                      <div class="p-6">
                        <div class="flex mb-4 items-center">
                          @include('page-builder.partials.image', ['image' => $item['avatar_7'], 'class' => 'block mr-1.5', 'placeholderClass' => 'block mr-1.5 size-10 rounded-full'])
                          @include('page-builder.partials.image', ['image' => $item['avatar_8'], 'class' => 'block mr-1.5', 'placeholderClass' => 'block mr-1.5 size-10 rounded-full'])
                          @include('page-builder.partials.image', ['image' => $item['avatar_9'], 'class' => 'block mr-1.5', 'placeholderClass' => 'block mr-1.5 size-10 rounded-full'])
                          @include('page-builder.partials.image', ['image' => $item['avatar_10'], 'class' => 'block mr-1.5', 'placeholderClass' => 'block mr-1.5 size-10 rounded-full'])
                          @include('page-builder.partials.image', ['image' => $item['avatar_11'], 'class' => 'block', 'placeholderClass' => 'block size-10 rounded-full'])
                        </div>
                        <p class="text-lg text-(--b-heading)">{{ $item['text_2'] }}</p>
                      </div>
                      <div class="px-8 py-4 bg-(--b-accent)">
                        <div class="flex items-center">
                          @include('page-builder.partials.image', ['image' => $item['avatar_12'], 'class' => 'block w-15 h-15 rounded-full', 'placeholderClass' => 'block w-15 h-15 rounded-full size-10'])
                          <div class="ml-5">
                            <span class="block text-xl text-(--b-button-text) font-semibold leading-none">{{ $item['text_3'] }}</span>
                            <span class="block text-sm text-(--b-button-text)">{{ $item['text_4'] }}</span>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="w-full lg:w-1/3 px-4">
                    <div class="flex flex-col justify-between h-full max-w-md mx-auto lg:max-w-none bg-(--b-background) rounded-3xl shadow-lg overflow-hidden">
                      <div class="p-6">
                        <div class="flex mb-4 items-center">
                          @include('page-builder.partials.image', ['image' => $item['avatar_13'], 'class' => 'block mr-1.5', 'placeholderClass' => 'block mr-1.5 size-10 rounded-full'])
                          @include('page-builder.partials.image', ['image' => $item['avatar_14'], 'class' => 'block mr-1.5', 'placeholderClass' => 'block mr-1.5 size-10 rounded-full'])
                          @include('page-builder.partials.image', ['image' => $item['avatar_15'], 'class' => 'block mr-1.5', 'placeholderClass' => 'block mr-1.5 size-10 rounded-full'])
                          @include('page-builder.partials.image', ['image' => $item['avatar_16'], 'class' => 'block mr-1.5', 'placeholderClass' => 'block mr-1.5 size-10 rounded-full'])
                          @include('page-builder.partials.image', ['image' => $item['avatar_17'], 'class' => 'block', 'placeholderClass' => 'block size-10 rounded-full'])
                        </div>
                        <p class="text-lg text-(--b-heading)">{{ $item['quote'] }}</p>
                      </div>
                      <div class="px-8 py-4 bg-(--b-accent)">
                        <div class="flex items-center">
                          @include('page-builder.partials.image', ['image' => $item['avatar_18'], 'class' => 'block w-15 h-15 rounded-full', 'placeholderClass' => 'block w-15 h-15 rounded-full size-10'])
                          <div class="ml-5">
                            <span class="block text-xl text-(--b-button-text) font-semibold leading-none">{{ $item['text_5'] }}</span>
                            <span class="block text-sm text-(--b-button-text)">{{ $item['text_6'] }}</span>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
            </div>
          @endforeach
            </div>
      </div>
    </div>
  </div>
</div>
