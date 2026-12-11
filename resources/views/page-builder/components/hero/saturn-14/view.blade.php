<div class="relative overflow-hidden overflow-x-clip">
  <div class="relative">
    <div class="relative container px-4 mx-auto">
      <div class="max-w-3xl">
        <div class="pl-8 md:pl-12 lg:pl-24 border-l-2 border-(--b-text)/20 mb-16">
          <h1 class="font-heading text-4xl sm:text-6xl md:text-8xl xl:text-9xl font-bold text-(--b-heading) mb-8 sm:mb-14">{{ $data['title'] }}</h1>
        </div>
        <div class="lg:flex mb-20 items-center">
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <div class="max-w-md mb-12 lg:mb-0 lg:mr-8">
            <p class="text-xl font-semibold text-(--b-text)">{{ $data['subtitle'] }}</p>
          </div>
          @endif
          <div>
            @if ($elements['avatars'] && filled($data['avatars']))
            <div class="flex mb-4 items-center">
              @foreach ($data['avatars'] as $item)
              @include('page-builder.partials.image', ['image' => $item['avatar'], 'class' => 'w-10 h-10', 'placeholderClass' => 'w-10 h-10 size-10 rounded-full'])
              @endforeach
              </div>
            @endif
            <div>
              <span class="relative group inline-block w-full sm:w-auto py-4 px-6 text-(--b-button-text) font-semibold bg-(--b-accent) rounded-md overflow-hidden">
                <div class="relative flex items-center justify-center">
                  @if ($elements['extra_text'] && filled($data['extra_text']))
                  <span class="mr-4">{{ $data['extra_text'] }}</span>
                  @endif
                  <span>
                    <svg width="8" height="12" viewbox="0 0 8 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M6.83 5.29L2.59 1.05C2.49704 0.956274 2.38644 0.881879 2.26458 0.83111C2.14272 0.780342 2.01202 0.754204 1.88 0.754204C1.74799 0.754204 1.61729 0.780342 1.49543 0.83111C1.37357 0.881879 1.26297 0.956274 1.17 1.05C0.983753 1.23736 0.879211 1.49082 0.879211 1.755C0.879211 2.01919 0.983753 2.27264 1.17 2.46L4.71 6L1.17 9.54C0.983753 9.72736 0.879211 9.98082 0.879211 10.245C0.879211 10.5092 0.983753 10.7626 1.17 10.95C1.26344 11.0427 1.37426 11.116 1.4961 11.1658C1.61794 11.2155 1.7484 11.2408 1.88 11.24C2.01161 11.2408 2.14207 11.2155 2.26391 11.1658C2.38575 11.116 2.49656 11.0427 2.59 10.95L6.83 6.71C6.92373 6.61704 6.99813 6.50644 7.04889 6.38458C7.09966 6.26272 7.1258 6.13201 7.1258 6C7.1258 5.86799 7.09966 5.73728 7.04889 5.61543C6.99813 5.49357 6.92373 5.38297 6.83 5.29Z" fill="currentColor"></path>
                    </svg>
                  </span>
                </div>
              </span>
            </div>
          </div>
        </div>
      </div>
      <div class="lg:flex items-center justify-between">
        <div class="flex mb-12 lg:mb-0 items-center">
          @if ($elements['stats'] && filled($data['stats']))
          @foreach ($data['stats'] as $item)
          <div>
            <span class="text-3xl sm:text-5xl font-semibold text-(--b-accent)">{{ $item['value'] }}</span>
            <span class="block text-sm text-(--b-text)">{{ $item['label'] }}</span>
          </div>
          @endforeach
          @endif
          <div class="h-12 w-px mx-14 bg-(--b-accent)/30"></div>
          </div>
        <div class="flex">
          <div class="mr-8 mt-2 text-(--b-text)">
            <svg width="84" height="10" viewbox="0 0 84 10" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M1 4.25C0.585786 4.25 0.25 4.58579 0.25 5C0.25 5.41421 0.585786 5.75 1 5.75L1 4.25ZM84 5.00001L76.5 0.669879L76.5 9.33013L84 5.00001ZM1 5.75L77.25 5.75001L77.25 4.25001L1 4.25L1 5.75Z" fill="currentColor"></path>
            </svg>
          </div>
          @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
          <div class="max-w-sm xl:max-w-lg">
            <p class="text-(--b-text)">{{ $data['extra_text_2'] }}</p>
          </div>
          @endif
        </div>
      </div>
    </div>
  </div>
</div>
