<div class="relative overflow-x-clip">
  <div class="flex flex-wrap md:flex-nowrap">
    <div class="w-full md:max-w-xs pt-24 pb-12 md:pb-24 px-8 bg-(--b-background)">
      <div class="mb-10 text-center">
        @if ($elements['image'])
        @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'block mb-16 mx-auto w-full aspect-[4/3] max-h-[40rem]'])
        @endif
        @if ($elements['badge'] && filled($data['badge']))
        <h3 class="pb-eyebrow mb-5 text-(--b-heading)">{{ $data['badge'] }}</h3>
        @endif
        @if ($elements['extra_text'] && filled($data['extra_text']))
        <p class="text-(--b-accent)">{{ $data['extra_text'] }}</p>
        @endif
      </div>
      @if ($elements['items'] && filled($data['items']))
      <div class="mb-14 md:mb-24">
        @foreach ($data['items'] as $item)
        <div class="py-3 px-6">
          <h4 class="text-sm text-(--b-heading)">{{ $item['text'] }}</h4>
        </div>
        @endforeach
        </div>
      @endif
      @if ($elements['link'])
      <div class="text-center">@include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'pb-btn'])</div>
      @endif
    </div>
    <div class="w-full md:w-auto pt-12 pb-24 md:pt-24 lg:pb-32 px-4 lg:pl-20">
      @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
      <span class="text-sm text-(--b-text) uppercase">{{ $data['extra_text_2'] }}</span>
      @endif
      <h1 class="pb-title mt-8 mb-12 text-(--b-heading)">{{ $data['title'] }}</h1>
      @if ($elements['note'] && filled($data['note']))
      <div class="inline-block py-2 px-8 mb-16 bg-(--b-background) rounded-full">
        <span class="underline">{{ $data['note'] }}</span>
      </div>
      @endif
      <div class="flex flex-wrap -mx-3 mb-14 md:mb-24">
        <div class="w-full lg:w-1/2 xl:w-1/3 px-3 mb-6 lg:mb-0">
          <div class="mb-6 shadow-lg rounded-t-4xl rounded-b-4xl overflow-hidden">
            <div class="py-4 px-8 bg-(--b-background)/40">
              <div class="flex items-center">
                @if ($elements['image_2'])
                @include('page-builder.partials.image', ['image' => $data['image_2'], 'role' => 'photo', 'frame' => 'mr-6 w-full aspect-[4/3] max-h-[40rem]'])
                @endif
                @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
                <h4 class="mr-auto text-(--b-heading)">{{ $data['extra_text_3'] }}</h4>
                @endif
                @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
                <span class="text-sm pl-1 text-(--b-text)">{{ $data['extra_text_4'] }}</span>
                @endif
              </div>
            </div>
            <div class="p-8 bg-(--b-background) overflow-hidden">
              @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
              <p class="text-sm mb-6 text-(--b-text)">{{ $data['extra_text_5'] }}</p>
              @endif
              <div class="flex mb-8 items-center">
                @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
                <span class="mr-6">{{ $data['extra_text_6'] }}</span>
                @endif
                <div class="flex">
                  <span class="inline-block mr-1">
                    <svg width="20" height="20" viewbox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M20 7.91677H12.4167L10 0.416763L7.58333 7.91677H0L6.18335 12.3168L3.81668 19.5834L10 15.0834L16.1834 19.5834L13.8167 12.3168L20 7.91677Z" fill="currentColor"></path>
                    </svg>
                  </span>
                  <span class="inline-block mr-1">
                    <svg width="20" height="20" viewbox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M20 7.91677H12.4167L10 0.416763L7.58333 7.91677H0L6.18335 12.3168L3.81668 19.5834L10 15.0834L16.1834 19.5834L13.8167 12.3168L20 7.91677Z" fill="currentColor"></path>
                    </svg>
                  </span>
                  <span class="inline-block mr-1">
                    <svg width="20" height="20" viewbox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M20 7.91677H12.4167L10 0.416763L7.58333 7.91677H0L6.18335 12.3168L3.81668 19.5834L10 15.0834L16.1834 19.5834L13.8167 12.3168L20 7.91677Z" fill="currentColor"></path>
                    </svg>
                  </span>
                  <span class="inline-block mr-1">
                    <svg width="20" height="20" viewbox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M20 7.91677H12.4167L10 0.416763L7.58333 7.91677H0L6.18335 12.3168L3.81668 19.5834L10 15.0834L16.1834 19.5834L13.8167 12.3168L20 7.91677Z" fill="currentColor"></path>
                    </svg>
                  </span>
                  <span class="inline-block text-(--b-heading)">
                    <svg width="20" height="20" viewbox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M20 7.91677H12.4167L10 0.416763L7.58333 7.91677H0L6.18335 12.3168L3.81668 19.5834L10 15.0834L16.1834 19.5834L13.8167 12.3168L20 7.91677Z" fill="currentColor"></path>
                    </svg>
                  </span>
                </div>
              </div>
              @if ($elements['items_3'] && filled($data['items_3']))
              <div class="-mb-2">
                @foreach ($data['items_3'] as $item)
                <div class="inline-flex items-center h-10 pl-1 pr-4 mb-2 bg-(--b-accent)/10 border-2 border-(--b-accent) rounded-full">
                  <div class="flex mr-2 w-6 h-6 items-center justify-center bg-(--b-background) rounded-full text-(--b-accent)">
                    <svg width="11" height="11" viewbox="0 0 11 11" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M10.016 6.366H6.38V10.092H4.472V6.366H0.836V4.638H4.472V0.911999H6.38V4.638H10.016V6.366Z" fill="currentColor"></path>
                    </svg>
                  </div>
                  <span class="text-sm text-(--b-accent)">{{ $item['text'] }}</span>
                </div>
                @endforeach
                </div>
              @endif
            </div>
          </div>
          @if ($elements['items_2'] && filled($data['items_2']))
          @foreach ($data['items_2'] as $item)
          <div class="shadow-lg rounded-t-4xl rounded-b-4xl">
            <div class="py-4 px-8 bg-(--b-background)/40">
              <div class="flex items-center">
                @include('page-builder.partials.image', ['image' => $item['image'], 'role' => 'photo', 'frame' => 'mr-6 w-full aspect-[4/3] max-h-[40rem]'])
                <h4 class="pb-heading mr-auto text-(--b-heading)">{{ $item['title'] }}</h4>
                <span class="text-sm pl-1 text-(--b-text)">{{ $item['text'] }}</span>
              </div>
            </div>
            <div class="p-8 bg-(--b-background) overflow-hidden">
              <p class="text-sm mb-6 text-(--b-text)">{{ $item['extra_text'] }}</p>
              <div class="flex mb-8 items-center">
                <span class="mr-6">{{ $item['extra_text_2'] }}</span>
                <div class="flex">
                  <span class="inline-block mr-1">
                    <svg width="20" height="20" viewbox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M20 7.91677H12.4167L10 0.416763L7.58333 7.91677H0L6.18335 12.3168L3.81668 19.5834L10 15.0834L16.1834 19.5834L13.8167 12.3168L20 7.91677Z" fill="currentColor"></path>
                    </svg>
                  </span>
                  <span class="inline-block mr-1">
                    <svg width="20" height="20" viewbox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M20 7.91677H12.4167L10 0.416763L7.58333 7.91677H0L6.18335 12.3168L3.81668 19.5834L10 15.0834L16.1834 19.5834L13.8167 12.3168L20 7.91677Z" fill="currentColor"></path>
                    </svg>
                  </span>
                  <span class="inline-block mr-1">
                    <svg width="20" height="20" viewbox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M20 7.91677H12.4167L10 0.416763L7.58333 7.91677H0L6.18335 12.3168L3.81668 19.5834L10 15.0834L16.1834 19.5834L13.8167 12.3168L20 7.91677Z" fill="currentColor"></path>
                    </svg>
                  </span>
                  <span class="inline-block mr-1">
                    <svg width="20" height="20" viewbox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M20 7.91677H12.4167L10 0.416763L7.58333 7.91677H0L6.18335 12.3168L3.81668 19.5834L10 15.0834L16.1834 19.5834L13.8167 12.3168L20 7.91677Z" fill="currentColor"></path>
                    </svg>
                  </span>
                  <span class="inline-block text-(--b-heading)">
                    <svg width="20" height="20" viewbox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M20 7.91677H12.4167L10 0.416763L7.58333 7.91677H0L6.18335 12.3168L3.81668 19.5834L10 15.0834L16.1834 19.5834L13.8167 12.3168L20 7.91677Z" fill="currentColor"></path>
                    </svg>
                  </span>
                </div>
              </div>
              <div class="-mb-2">
                <div class="inline-flex items-center h-10 pl-1 pr-4 mb-2 bg-(--b-accent)/10 border-2 border-(--b-accent) rounded-full">
                  <div class="flex mr-2 w-6 h-6 items-center justify-center bg-(--b-background) rounded-full text-(--b-accent)">
                    <svg width="11" height="11" viewbox="0 0 11 11" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M10.016 6.366H6.38V10.092H4.472V6.366H0.836V4.638H4.472V0.911999H6.38V4.638H10.016V6.366Z" fill="currentColor"></path>
                    </svg>
                  </div>
                  <span class="text-sm text-(--b-accent)">{{ $item['extra_text_3'] }}</span>
                </div>
              </div>
            </div>
          </div>
          @endforeach
          @endif
          </div>
        <div class="w-full lg:w-1/2 xl:w-1/3 px-3">
          @foreach ($data['testimonials'] as $item)
          <div class="mb-6 shadow-lg rounded-t-4xl rounded-b-4xl overflow-hidden">
            <div class="py-4 px-8 bg-(--b-background)/40">
              <div class="flex items-center">
                @include('page-builder.partials.image', ['image' => $item['avatar'], 'role' => 'avatar', 'frame' => 'mr-6 size-12'])
                <h4 class="pb-heading mr-auto text-(--b-heading)">{{ $item['name'] }}</h4>
                <span class="text-sm text-(--b-text)">{{ $item['role'] }}</span>
              </div>
            </div>
            <div class="p-8 bg-(--b-background) overflow-hidden">
              <p class="pb-quote mb-6 text-(--b-text)">{{ $item['quote'] }}</p>
              <div class="flex mb-8 items-center">
                <span class="mr-6">{{ $item['text'] }}</span>
                <div class="flex">
                  <span class="inline-block mr-1">
                    <svg width="20" height="20" viewbox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M20 7.91677H12.4167L10 0.416763L7.58333 7.91677H0L6.18335 12.3168L3.81668 19.5834L10 15.0834L16.1834 19.5834L13.8167 12.3168L20 7.91677Z" fill="currentColor"></path>
                    </svg>
                  </span>
                  <span class="inline-block mr-1">
                    <svg width="20" height="20" viewbox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M20 7.91677H12.4167L10 0.416763L7.58333 7.91677H0L6.18335 12.3168L3.81668 19.5834L10 15.0834L16.1834 19.5834L13.8167 12.3168L20 7.91677Z" fill="currentColor"></path>
                    </svg>
                  </span>
                  <span class="inline-block mr-1">
                    <svg width="20" height="20" viewbox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M20 7.91677H12.4167L10 0.416763L7.58333 7.91677H0L6.18335 12.3168L3.81668 19.5834L10 15.0834L16.1834 19.5834L13.8167 12.3168L20 7.91677Z" fill="currentColor"></path>
                    </svg>
                  </span>
                  <span class="inline-block mr-1">
                    <svg width="20" height="20" viewbox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M20 7.91677H12.4167L10 0.416763L7.58333 7.91677H0L6.18335 12.3168L3.81668 19.5834L10 15.0834L16.1834 19.5834L13.8167 12.3168L20 7.91677Z" fill="currentColor"></path>
                    </svg>
                  </span>
                  <span class="inline-block text-(--b-heading)">
                    <svg width="20" height="20" viewbox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M20 7.91677H12.4167L10 0.416763L7.58333 7.91677H0L6.18335 12.3168L3.81668 19.5834L10 15.0834L16.1834 19.5834L13.8167 12.3168L20 7.91677Z" fill="currentColor"></path>
                    </svg>
                  </span>
                </div>
              </div>
              <div class="-mb-2">
                @foreach ($pb->lines($item['features']) as $line)
                <div class="inline-flex items-center h-10 pl-1 pr-4 mb-2 bg-(--b-accent)/10 border-2 border-(--b-accent) rounded-full">
                  <div class="flex mr-2 w-6 h-6 items-center justify-center bg-(--b-background) rounded-full text-(--b-accent)">
                    <svg width="11" height="11" viewbox="0 0 11 11" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M10.016 6.366H6.38V10.092H4.472V6.366H0.836V4.638H4.472V0.911999H6.38V4.638H10.016V6.366Z" fill="currentColor"></path>
                    </svg>
                  </div>
                  <span class="text-xs text-(--b-accent) font-heading font-medium">{{ $line }}</span>
                </div>
                @endforeach
                </div>
            </div>
          </div>
          @endforeach
          </div>
        <div class="hidden xl:block xl:w-1/3 px-3">
          @if ($elements['items_4'] && filled($data['items_4']))
          @foreach ($data['items_4'] as $item)
          <div class="mb-6 shadow-lg rounded-t-4xl rounded-b-4xl overflow-hidden">
            <div class="pt-3 pb-1 px-8 bg-(--b-background)/40">
              <div class="flex items-center">
                @include('page-builder.partials.image', ['image' => $item['image'], 'role' => 'photo', 'frame' => 'mr-6 w-full aspect-[4/3] max-h-[40rem]'])
                <h4 class="pb-heading mr-auto text-(--b-heading)">{{ $item['title'] }}</h4>
                <span class="text-sm pl-1 text-(--b-text)">{{ $item['text'] }}</span>
              </div>
            </div>
            <div class="p-8 bg-(--b-background) overflow-hidden">
              <p class="text-sm mb-6 text-(--b-text)">{{ $item['extra_text'] }}</p>
              <div class="flex mb-8 items-center">
                <span class="mr-6">{{ $item['extra_text_2'] }}</span>
                <div class="flex">
                  <span class="inline-block mr-1">
                    <svg width="20" height="20" viewbox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M20 7.91677H12.4167L10 0.416763L7.58333 7.91677H0L6.18335 12.3168L3.81668 19.5834L10 15.0834L16.1834 19.5834L13.8167 12.3168L20 7.91677Z" fill="currentColor"></path>
                    </svg>
                  </span>
                  <span class="inline-block mr-1">
                    <svg width="20" height="20" viewbox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M20 7.91677H12.4167L10 0.416763L7.58333 7.91677H0L6.18335 12.3168L3.81668 19.5834L10 15.0834L16.1834 19.5834L13.8167 12.3168L20 7.91677Z" fill="currentColor"></path>
                    </svg>
                  </span>
                  <span class="inline-block mr-1">
                    <svg width="20" height="20" viewbox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M20 7.91677H12.4167L10 0.416763L7.58333 7.91677H0L6.18335 12.3168L3.81668 19.5834L10 15.0834L16.1834 19.5834L13.8167 12.3168L20 7.91677Z" fill="currentColor"></path>
                    </svg>
                  </span>
                  <span class="inline-block mr-1">
                    <svg width="20" height="20" viewbox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M20 7.91677H12.4167L10 0.416763L7.58333 7.91677H0L6.18335 12.3168L3.81668 19.5834L10 15.0834L16.1834 19.5834L13.8167 12.3168L20 7.91677Z" fill="currentColor"></path>
                    </svg>
                  </span>
                  <span class="inline-block text-(--b-heading)">
                    <svg width="20" height="20" viewbox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M20 7.91677H12.4167L10 0.416763L7.58333 7.91677H0L6.18335 12.3168L3.81668 19.5834L10 15.0834L16.1834 19.5834L13.8167 12.3168L20 7.91677Z" fill="currentColor"></path>
                    </svg>
                  </span>
                </div>
              </div>
              <div class="-mb-2">
                <div class="inline-flex w-full md:w-auto mb-2">
                  <div class="flex items-center h-10 pl-1 pr-4 bg-(--b-accent)/10 border-2 border-(--b-accent) rounded-full">
                    <div class="flex mr-2 w-6 h-6 items-center justify-center bg-(--b-background) rounded-full text-(--b-accent)">
                      <svg width="11" height="11" viewbox="0 0 11 11" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M10.016 6.366H6.38V10.092H4.472V6.366H0.836V4.638H4.472V0.911999H6.38V4.638H10.016V6.366Z" fill="currentColor"></path>
                      </svg>
                    </div>
                    <span class="text-sm text-(--b-accent)">{{ $item['extra_text_3'] }}</span>
                  </div>
                </div>
              </div>
            </div>
          </div>
          @endforeach
          @endif
          <div class="shadow-lg rounded-t-4xl rounded-b-4xl">
            <div class="py-4 px-8 bg-(--b-background)/40">
              <div class="flex items-center">
                @if ($elements['image_3'])
                @include('page-builder.partials.image', ['image' => $data['image_3'], 'role' => 'photo', 'frame' => 'mr-6 w-full aspect-[4/3] max-h-[40rem]'])
                @endif
                @if ($elements['extra_text_7'] && filled($data['extra_text_7']))
                <h4 class="mr-auto text-(--b-heading)">{{ $data['extra_text_7'] }}</h4>
                @endif
                @if ($elements['extra_text_8'] && filled($data['extra_text_8']))
                <span class="text-sm pl-1 text-(--b-text)">{{ $data['extra_text_8'] }}</span>
                @endif
              </div>
            </div>
            <div class="p-8 bg-(--b-background) overflow-hidden">
              @if ($elements['extra_text_9'] && filled($data['extra_text_9']))
              <p class="text-sm mb-6 text-(--b-text)">{{ $data['extra_text_9'] }}</p>
              @endif
              <div class="flex mb-8 items-center">
                @if ($elements['extra_text_10'] && filled($data['extra_text_10']))
                <span class="mr-6">{{ $data['extra_text_10'] }}</span>
                @endif
                <div class="flex">
                  <span class="inline-block mr-1">
                    <svg width="20" height="20" viewbox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M20 7.91677H12.4167L10 0.416763L7.58333 7.91677H0L6.18335 12.3168L3.81668 19.5834L10 15.0834L16.1834 19.5834L13.8167 12.3168L20 7.91677Z" fill="currentColor"></path>
                    </svg>
                  </span>
                  <span class="inline-block mr-1">
                    <svg width="20" height="20" viewbox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M20 7.91677H12.4167L10 0.416763L7.58333 7.91677H0L6.18335 12.3168L3.81668 19.5834L10 15.0834L16.1834 19.5834L13.8167 12.3168L20 7.91677Z" fill="currentColor"></path>
                    </svg>
                  </span>
                  <span class="inline-block mr-1">
                    <svg width="20" height="20" viewbox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M20 7.91677H12.4167L10 0.416763L7.58333 7.91677H0L6.18335 12.3168L3.81668 19.5834L10 15.0834L16.1834 19.5834L13.8167 12.3168L20 7.91677Z" fill="currentColor"></path>
                    </svg>
                  </span>
                  <span class="inline-block mr-1">
                    <svg width="20" height="20" viewbox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M20 7.91677H12.4167L10 0.416763L7.58333 7.91677H0L6.18335 12.3168L3.81668 19.5834L10 15.0834L16.1834 19.5834L13.8167 12.3168L20 7.91677Z" fill="currentColor"></path>
                    </svg>
                  </span>
                  <span class="inline-block text-(--b-heading)">
                    <svg width="20" height="20" viewbox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M20 7.91677H12.4167L10 0.416763L7.58333 7.91677H0L6.18335 12.3168L3.81668 19.5834L10 15.0834L16.1834 19.5834L13.8167 12.3168L20 7.91677Z" fill="currentColor"></path>
                    </svg>
                  </span>
                </div>
              </div>
              @if ($elements['items_5'] && filled($data['items_5']))
              <div class="-mb-2">
                @foreach ($data['items_5'] as $item)
                <div class="inline-flex items-center h-10 pl-1 pr-4 mb-2 bg-(--b-accent)/10 border-2 border-(--b-accent) rounded-full">
                  <div class="flex mr-2 w-6 h-6 items-center justify-center bg-(--b-background) rounded-full text-(--b-accent)">
                    <svg width="11" height="11" viewbox="0 0 11 11" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M10.016 6.366H6.38V10.092H4.472V6.366H0.836V4.638H4.472V0.911999H6.38V4.638H10.016V6.366Z" fill="currentColor"></path>
                    </svg>
                  </div>
                  <span class="text-sm text-(--b-accent)">{{ $item['text'] }}</span>
                </div>
                @endforeach
                </div>
              @endif
            </div>
          </div>
          </div>
      </div>
      <div class="text-center">
        @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn w-full md:w-auto h-full'])
      </div>
    </div>
  </div>
</div>
