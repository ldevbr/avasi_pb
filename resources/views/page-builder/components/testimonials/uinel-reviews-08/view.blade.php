<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap -mx-2 mb-6">
      <div class="w-full xl:w-3/5 px-2 mb-4 xl:mb-0">
        <div class="flex items-center py-12 px-8 h-full bg-(--b-background) rounded-3xl">
          <div class="flex flex-wrap items-center justify-between w-full -mx-2">
            @if ($elements['image'])
            <div class="w-full md:w-auto px-2 mb-4 md:mb-0">
              <span class="block mx-auto">
                @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'h-24 object-cover', 'placeholderClass' => 'h-24 object-cover w-full'])
              </span>
            </div>
            @endif
            <div class="w-full md:w-auto px-2 mb-8 md:mb-0">
              @if ($elements['link'])
              @include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'block mb-2 text-2xl xl:text-3xl font-heading font-medium hover:underline'])
              @endif
              @if ($elements['items_2'] && filled($data['items_2']))
              <div class="flex">
                @foreach ($data['items_2'] as $item)
                <p class="text-sm font-heading font-medium mr-2">{{ $item['text'] }}</p>
                @endforeach
                </div>
              @endif
            </div>
            @if ($elements['badge'] && filled($data['badge']))
            <div class="w-full md:w-auto px-2 mb-8 md:mb-0">
              <p class="text-xl text-(--b-accent) font-heading font-medium">{{ $data['badge'] }}</p>
            </div>
            @endif
            @if ($elements['link_2'])
            <div class="w-full md:w-auto px-2">@include('page-builder.partials.button', ['button' => $data['link_2'], 'class' => 'pb-btn inline-block w-full md:w-auto py-4 px-6 text-center leading-8 font-heading font-medium tracking-tighter text-xl'])</div>
            @endif
          </div>
        </div>
      </div>
      @if ($elements['items'] && filled($data['items']))
      @foreach ($data['items'] as $item)
      <div class="w-full md:w-1/2 xl:w-1/5 px-2 mb-4 md:mb-0">
        <div class="py-12 px-12 h-full bg-(--b-background) rounded-3xl">
          <p class="font-heading font-medium">{{ $item['title'] }}</p>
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
            <span class="inline-block text-(--b-background)">
              <svg width="20" height="20" viewbox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M20 7.91677H12.4167L10 0.416763L7.58333 7.91677H0L6.18335 12.3168L3.81668 19.5834L10 15.0834L16.1834 19.5834L13.8167 12.3168L20 7.91677Z" fill="currentColor"></path>
              </svg>
            </span>
          </div>
          <p class="text-sm text-(--b-text) font-medium">{{ $item['text'] }}</p>
        </div>
      </div>
      @endforeach
      @endif
      </div>
    <div class="pt-10 pb-24 px-4 md:px-8 lg:px-20 bg-(--b-background) rounded-3xl">
      <div class="relative flex flex-wrap pb-10 mb-20 border-b border-(--b-text)/20">
        @if ($elements['link_3'])
        @include('page-builder.partials.button', ['button' => $data['link_3'], 'class' => 'inline-block w-full md:w-1/3 px-4 mb-4 md:mb-0 text-xl text-(--b-accent) font-heading font-medium'])
        @endif
        @if ($elements['link_4'])
        @include('page-builder.partials.button', ['button' => $data['link_4'], 'class' => 'inline-block w-full md:w-1/3 px-4 mb-4 md:mb-0 text-xl font-heading font-medium'])
        @endif
        @if ($elements['link_5'])
        @include('page-builder.partials.button', ['button' => $data['link_5'], 'class' => 'inline-block w-full md:w-1/3 px-4 text-xl font-heading font-medium'])
        @endif
      </div>
      <div>
        <div class="flex flex-wrap justify-center -mx-3 mb-14 md:mb-28">
          <div class="shrink-0 w-full lg:w-1/3 px-3 mb-3">
            <div class="pt-3 pb-4 md:pb-1 px-4 md:px-8">
              <div class="flex items-center">
                @if ($elements['image_2'])
                @include('page-builder.partials.image', ['image' => $data['image_2'], 'class' => 'mr-6 w-full', 'placeholderClass' => 'mr-6 w-full aspect-[4/3]'])
                @endif
                <h4 class="mr-auto text-lg font-heading font-medium text-(--b-heading)">{{ $data['title'] }}</h4>
                @if ($elements['note'] && filled($data['note']))
                <span class="text-sm text-(--b-text) font-medium">{{ $data['note'] }}</span>
                @endif
              </div>
            </div>
            <div class="p-8 bg-(--b-background) shadow-lg rounded-3xl overflow-hidden">
              @if ($elements['extra_text'] && filled($data['extra_text']))
              <p class="mb-6 text-sm text-(--b-text) leading-loose">{{ $data['extra_text'] }}</p>
              @endif
              <div class="flex mb-8 items-center">
                @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
                <span class="mr-6 text-xl font-heading font-medium">{{ $data['extra_text_2'] }}</span>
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
                  <span class="inline-block text-(--b-background)">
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
                  <span class="text-xs text-(--b-accent) font-heading font-medium">{{ $item['text'] }}</span>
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
                @include('page-builder.partials.image', ['image' => $item['avatar'], 'class' => 'mr-6', 'placeholderClass' => 'mr-6 size-10 rounded-full'])
                <h4 class="mr-auto text-lg font-heading font-medium text-(--b-heading)">{{ $item['name'] }}</h4>
                <span class="text-sm text-(--b-text) font-medium">{{ $item['role'] }}</span>
              </div>
            </div>
            <div class="p-8 bg-(--b-background) shadow-lg rounded-3xl overflow-hidden">
              <p class="mb-6 text-sm text-(--b-text) leading-loose">{{ $item['quote'] }}</p>
              <div class="flex mb-8 items-center">
                <span class="mr-6 text-xl font-heading font-medium">{{ $item['text'] }}</span>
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
                  <span class="inline-block text-(--b-background)">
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
                @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'mr-6 w-full', 'placeholderClass' => 'mr-6 w-full aspect-[4/3]'])
                <h4 class="mr-auto text-lg font-heading font-medium text-(--b-heading)">{{ $item['title'] }}</h4>
                <span class="text-sm text-(--b-text) font-medium">{{ $item['text'] }}</span>
              </div>
            </div>
            <div class="p-8 bg-(--b-background) shadow-lg rounded-3xl overflow-hidden">
              <p class="mb-6 text-sm text-(--b-text) leading-loose">{{ $item['extra_text'] }}</p>
              <div class="flex mb-8 items-center">
                <span class="mr-6 text-xl font-heading font-medium">{{ $item['extra_text_2'] }}</span>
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
                  <span class="inline-block text-(--b-background)">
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
                  <span class="text-xs text-(--b-accent) font-heading font-medium">{{ $item['extra_text_3'] }}</span>
                </div>
              </div>
            </div>
          </div>
          @endforeach
          @endif
          <div class="hidden shrink-0 w-full lg:w-1/3 px-3 mb-3">
            <div class="pt-3 pb-4 md:pb-1 px-4 md:px-8">
              <div class="flex items-center">
                @if ($elements['image_3'])
                @include('page-builder.partials.image', ['image' => $data['image_3'], 'class' => 'mr-6 w-full', 'placeholderClass' => 'mr-6 w-full aspect-[4/3]'])
                @endif
                @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
                <h4 class="mr-auto text-lg font-heading font-medium text-(--b-heading)">{{ $data['extra_text_3'] }}</h4>
                @endif
                @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
                <span class="text-sm text-(--b-text) font-medium">{{ $data['extra_text_4'] }}</span>
                @endif
              </div>
            </div>
            <div class="p-8 bg-(--b-background) shadow-lg rounded-3xl overflow-hidden">
              @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
              <p class="mb-6 text-sm text-(--b-text) leading-loose">{{ $data['extra_text_5'] }}</p>
              @endif
              <div class="flex mb-8 items-center">
                @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
                <span class="mr-6 text-xl font-heading font-medium">{{ $data['extra_text_6'] }}</span>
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
                  <span class="inline-block text-(--b-background)">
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
                  <span class="text-xs text-(--b-accent) font-heading font-medium">{{ $item['text'] }}</span>
                </div>
                @endforeach
                </div>
              @endif
            </div>
          </div>
          </div>
        <div class="text-center">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-block py-4 px-10 text-center leading-8 font-heading font-medium tracking-tighter text-xl'])</div>
      </div>
    </div>
  </div>
</div>
