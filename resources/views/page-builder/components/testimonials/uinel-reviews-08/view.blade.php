<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-wrap -mx-2 mb-6">
      <div class="w-full xl:w-3/5 px-2 mb-4 xl:mb-0">
        <div class="pb-card flex items-center py-12 px-8 h-full bg-(--b-background)">
          <div class="flex flex-wrap items-center justify-between w-full -mx-2">
            @if ($elements['image'])
            <div class="w-full md:w-auto px-2 mb-4 md:mb-0">
              <span class="block mx-auto">
                @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'h-24 w-full'])
              </span>
            </div>
            @endif
            <div class="w-full md:w-auto px-2 mb-8 md:mb-0">
              @if ($elements['link'])
              @include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'pb-link block mb-2'])
              @endif
              @if ($elements['items_2'] && filled($data['items_2']))
              <div class="flex">
                @foreach ($data['items_2'] as $item)
                <p class="text-sm mr-2">{{ $item['text'] }}</p>
                @endforeach
                </div>
              @endif
            </div>
            @if ($elements['badge'] && filled($data['badge']))
            <div class="w-full md:w-auto px-2 mb-8 md:mb-0">
              <p class="pb-eyebrow text-(--b-accent)">{{ $data['badge'] }}</p>
            </div>
            @endif
            @if ($elements['link_2'])
            <div class="w-full md:w-auto px-2">@include('page-builder.partials.button', ['button' => $data['link_2'], 'class' => 'pb-btn w-full md:w-auto'])</div>
            @endif
          </div>
        </div>
      </div>
      @if ($elements['items'] && filled($data['items']))
      @foreach ($data['items'] as $item)
      <div class="w-full md:w-1/2 xl:w-1/5 px-2 mb-4 md:mb-0">
        <div class="pb-card py-12 px-12 h-full bg-(--b-background)">
          <p class="pb-heading">{{ $item['title'] }}</p>
          <div class="flex mb-3">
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
          <p class="text-sm text-(--b-text)">{{ $item['text'] }}</p>
        </div>
      </div>
      @endforeach
      @endif
      </div>
    <div class="pb-card pt-10 pb-24 px-4 md:px-8 lg:px-20 bg-(--b-background)">
      <div class="relative flex flex-wrap pb-10 mb-20 border-b border-(--b-text)/20">
        @if ($elements['link_3'])
        @include('page-builder.partials.button', ['button' => $data['link_3'], 'class' => 'pb-link inline-block w-full md:w-1/3 px-4 mb-4 md:mb-0'])
        @endif
        @if ($elements['link_4'])
        @include('page-builder.partials.button', ['button' => $data['link_4'], 'class' => 'pb-link inline-block w-full md:w-1/3 px-4 mb-4 md:mb-0'])
        @endif
        @if ($elements['link_5'])
        @include('page-builder.partials.button', ['button' => $data['link_5'], 'class' => 'pb-link inline-block w-full md:w-1/3 px-4'])
        @endif
      </div>
      <div>
        <div class="flex flex-wrap justify-center -mx-3 mb-14 md:mb-28">
          <div class="shrink-0 w-full lg:w-1/3 px-3 mb-3">
            <div class="pt-3 pb-4 md:pb-1 px-4 md:px-8">
              <div class="flex items-center">
                @if ($elements['image_2'])
                @include('page-builder.partials.image', ['image' => $data['image_2'], 'role' => 'photo', 'frame' => 'mr-6 w-full aspect-[4/3] max-h-[40rem]'])
                @endif
                <h2 class="pb-title mr-auto text-(--b-heading)">{{ $data['title'] }}</h2>
                @if ($elements['note'] && filled($data['note']))
                <span class="text-sm text-(--b-text)">{{ $data['note'] }}</span>
                @endif
              </div>
            </div>
            <div class="pb-card p-8 bg-(--b-background) shadow-lg overflow-hidden">
              @if ($elements['extra_text'] && filled($data['extra_text']))
              <p class="text-sm mb-6 text-(--b-text)">{{ $data['extra_text'] }}</p>
              @endif
              <div class="flex mb-8 items-center">
                @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
                <span class="mr-6">{{ $data['extra_text_2'] }}</span>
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
              @if ($elements['items_4'] && filled($data['items_4']))
              <div class="-mb-2">
                @foreach ($data['items_4'] as $item)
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
          @foreach ($data['testimonials'] as $item)
          <div class="shrink-0 w-full lg:w-1/3 px-3 mb-3">
            <div class="pt-3 pb-4 md:pb-1 px-4 md:px-8">
              <div class="flex items-center">
                @include('page-builder.partials.image', ['image' => $item['avatar'], 'role' => 'avatar', 'frame' => 'mr-6 size-12'])
                <h4 class="pb-heading mr-auto text-(--b-heading)">{{ $item['name'] }}</h4>
                <span class="text-sm text-(--b-text)">{{ $item['role'] }}</span>
              </div>
            </div>
            <div class="pb-card p-8 bg-(--b-background) shadow-lg overflow-hidden">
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
          @if ($elements['items_3'] && filled($data['items_3']))
          @foreach ($data['items_3'] as $item)
          <div class="shrink-0 w-full lg:w-1/3 px-3 mb-3">
            <div class="pt-3 pb-4 md:pb-1 px-4 md:px-8">
              <div class="flex items-center">
                @include('page-builder.partials.image', ['image' => $item['image'], 'role' => 'photo', 'frame' => 'mr-6 w-full aspect-[4/3] max-h-[40rem]'])
                <h4 class="pb-heading mr-auto text-(--b-heading)">{{ $item['title'] }}</h4>
                <span class="text-sm text-(--b-text)">{{ $item['text'] }}</span>
              </div>
            </div>
            <div class="pb-card p-8 bg-(--b-background) shadow-lg overflow-hidden">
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
          <div class="shrink-0 w-full lg:w-1/3 px-3 mb-3">
            <div class="pt-3 pb-4 md:pb-1 px-4 md:px-8">
              <div class="flex items-center">
                @if ($elements['image_3'])
                @include('page-builder.partials.image', ['image' => $data['image_3'], 'role' => 'photo', 'frame' => 'mr-6 w-full aspect-[4/3] max-h-[40rem]'])
                @endif
                @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
                <h4 class="mr-auto text-(--b-heading)">{{ $data['extra_text_3'] }}</h4>
                @endif
                @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
                <span class="text-sm text-(--b-text)">{{ $data['extra_text_4'] }}</span>
                @endif
              </div>
            </div>
            <div class="pb-card p-8 bg-(--b-background) shadow-lg overflow-hidden">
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
        <div class="text-center">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn'])</div>
      </div>
    </div>
  </div>
</div>
