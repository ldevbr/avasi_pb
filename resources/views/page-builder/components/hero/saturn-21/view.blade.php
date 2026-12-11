<div class="relative overflow-hidden overflow-x-clip">
  @if ($elements['image'])
  @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'absolute top-0 right-0 w-52 md:w-auto', 'placeholderClass' => 'absolute top-0 right-0 w-52 md:w-auto aspect-[4/3]'])
  @endif
  <div class="relative container px-4 mx-auto">
    <div class="flex flex-wrap -mx-4 items-center">
      <div class="w-full lg:w-1/2 px-4 mb-16 lg:mb-0">
        <div class="max-w-xl mx-auto lg:mx-0 lg:max-w-2xl relative z-10">
          @if ($elements['badge'] && filled($data['badge']))
          <span class="inline-block py-2 px-5 mb-8 font-semibold text-(--b-accent) bg-(--b-accent)/10 rounded-full">{{ $data['badge'] }}</span>
          @endif
          <h1 class="font-heading text-5xl sm:text-6xl md:text-8xl xl:text-9xl font-bold text-(--b-heading) mb-8 sm:mb-14">{{ $data['title'] }}</h1>
          <div class="lg:flex mb-24 items-center">
            <div class="mb-10 lg:mb-0 lg:mr-10">
              <svg width="120" height="10" viewbox="0 0 120 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M1 4.25C0.585786 4.25 0.25 4.58579 0.25 5C0.25 5.41421 0.585786 5.75 1 5.75L1 4.25ZM120 5.00001L112.5 0.669883L112.5 9.33014L120 5.00001ZM1 5.75L113.25 5.75001L113.25 4.25001L1 4.25L1 5.75Z" fill="currentColor"></path>
              </svg>
            </div>
            <span class="relative group inline-block w-full sm:w-auto py-4 px-8 text-(--b-button-text) font-semibold bg-(--b-accent) rounded-md overflow-hidden">
              <div class="relative flex items-center justify-center">
                @if ($elements['subtitle'] && filled($data['subtitle']))
                <span class="mr-4">{{ $data['subtitle'] }}</span>
                @endif
                <span>
                  <svg width="8" height="12" viewbox="0 0 8 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M6.83 5.29L2.59 1.05C2.49704 0.956274 2.38644 0.881879 2.26458 0.83111C2.14272 0.780342 2.01202 0.754204 1.88 0.754204C1.74799 0.754204 1.61729 0.780342 1.49543 0.83111C1.37357 0.881879 1.26297 0.956274 1.17 1.05C0.983753 1.23736 0.879211 1.49082 0.879211 1.755C0.879211 2.01919 0.983753 2.27264 1.17 2.46L4.71 6L1.17 9.54C0.983753 9.72736 0.879211 9.98082 0.879211 10.245C0.879211 10.5092 0.983753 10.7626 1.17 10.95C1.26344 11.0427 1.37426 11.116 1.4961 11.1658C1.61794 11.2155 1.7484 11.2408 1.88 11.24C2.01161 11.2408 2.14207 11.2155 2.26391 11.1658C2.38575 11.116 2.49656 11.0427 2.59 10.95L6.83 6.71C6.92373 6.61704 6.99813 6.50644 7.04889 6.38458C7.09966 6.26272 7.1258 6.13201 7.1258 6C7.1258 5.86799 7.09966 5.73728 7.04889 5.61543C6.99813 5.49357 6.92373 5.38297 6.83 5.29Z" fill="currentColor"></path>
                  </svg>
                </span>
              </div>
            </span>
          </div>
          <div>
            @if ($elements['extra_text'] && filled($data['extra_text']))
            <span class="block mb-6 text-sm font-semibold text-(--b-text)">{{ $data['extra_text'] }}</span>
            @endif
            @if ($elements['logos'] && filled($data['logos']))
            <div class="flex items-center -mx-4">
              @foreach ($data['logos'] as $item)
              <div class="w-1/3 px-4">
                @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => 'block', 'placeholderClass' => 'block h-8 w-28'])
              </div>
              @endforeach
              </div>
            @endif
          </div>
        </div>
      </div>
      <div class="w-full lg:w-1/2 px-4">
        <div class="relative max-w-xl lg:max-w-lg mx-auto lg:mr-0">
          @if ($elements['image_2'])
          @include('page-builder.partials.image', ['image' => $data['image_2'], 'class' => 'relative block h-112 md:h-150 w-full', 'placeholderClass' => 'relative block h-112 md:h-150 w-full'])
          @endif
          <div class="absolute bottom-0 right-0 p-7">
            <div class="p-6 bg-(--b-background) rounded-2xl">
              <div class="flex mb-14 items-center">
                @if ($elements['avatars'] && filled($data['avatars']))
                @foreach ($data['avatars'] as $item)
                @include('page-builder.partials.image', ['image' => $item['avatar'], 'class' => 'w-10 h-10', 'placeholderClass' => 'w-10 h-10 size-10 rounded-full'])
                @endforeach
                @endif
                @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
                <div class="p-px bg-(--b-background) rounded-full -ml-2">
                  <div class="flex items-center justify-center w-10 h-10 rounded-full bg-(--b-surface)">
                    <span class="font-semibold">{{ $data['extra_text_2'] }}</span>
                  </div>
                </div>
                @endif
              </div>
              @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
              <span class="block mb-2 text-4xl font-bold">{{ $data['extra_text_3'] }}</span>
              @endif
              @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
              <span class="font-medium text-(--b-heading)">{{ $data['extra_text_4'] }}</span>
              @endif
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
