<div class="rounded-t-full overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    @if ($elements['badge'] && filled($data['badge']))
    <span class="text-xs text-(--b-text) uppercase tracking-wide">{{ $data['badge'] }}</span>
    @endif
    <h1 class="mt-8 mb-14 md:mb-24 text-8xl md:text-9xl xl:text-9xl font-heading font-medium leading-tight text-(--b-heading)">{{ $data['title'] }}</h1>
    <div class="flex flex-wrap -mx-2 mb-14">
      <div class="w-full xl:w-3/5 px-2 mb-4 xl:mb-0">
        <div class="flex items-center h-full py-12 px-8 bg-(--b-background) rounded-3xl">
          <div class="flex flex-wrap items-center justify-between w-full -mx-2">
            @if ($elements['image'])
            <div class="w-full md:w-auto px-2 mb-4 md:mb-0">
              <span class="block mx-auto">
                @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'h-24 object-cover', 'placeholderClass' => 'h-24 object-cover w-full'])
              </span>
            </div>
            @endif
            <div class="w-full md:w-auto px-2 mb-8 md:mb-0">
              @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'block mb-2 text-2xl xl:text-3xl font-heading font-medium hover:underline'])
              @if ($elements['items_3'] && filled($data['items_3']))
              <div class="flex">
                @foreach ($data['items_3'] as $item)
                <p class="text-sm font-heading font-medium mr-2">{{ $item['text'] }}</p>
                @endforeach
                </div>
              @endif
            </div>
            @if ($elements['note'] && filled($data['note']))
            <div class="w-full md:w-auto px-2 mb-8 md:mb-0">
              <p class="text-xl text-(--b-accent) font-heading font-medium">{{ $data['note'] }}</p>
            </div>
            @endif
            @if ($elements['secondary_button'])
            <div class="w-full md:w-auto px-2">@include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn inline-block w-full md:w-auto py-4 px-6 text-center leading-8 font-heading font-medium tracking-tighter text-xl'])</div>
            @endif
          </div>
        </div>
      </div>
      @if ($elements['items_2'] && filled($data['items_2']))
      @foreach ($data['items_2'] as $item)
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
    @if ($elements['link'])
    @include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'inline-block mb-14 text-3xl font-heading font-medium underline hover:text-(--b-text)'])
    @endif
    @foreach ($data['testimonials'] as $item)
    <div class="mb-2 shadow-lg rounded-t-4xl rounded-b-4xl overflow-hidden">
      <div class="pt-3 pb-3 md:pb-1 px-4 md:px-16 bg-(--b-background)/40">
        <div class="flex flex-wrap items-center">
          @include('page-builder.partials.image', ['image' => $item['avatar'], 'class' => 'mr-6', 'placeholderClass' => 'mr-6 size-10 rounded-full'])
          <h4 class="w-full md:w-auto text-xl font-heading font-medium text-(--b-heading)">{{ $item['name'] }}</h4>
          <div class="w-full md:w-px h-2 md:h-8 mx-8 bg-transparent md:bg-(--b-surface)"></div>
          <span class="mr-4 text-xl font-heading font-medium">{{ $item['role'] }}</span>
          <div class="inline-flex">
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
      </div>
      <div class="px-4 overflow-hidden md:px-16 pt-8 pb-12 bg-(--b-background)">
        <div class="flex flex-wrap">
          <div class="w-full md:w-2/3 mb-6 md:mb-0">
            <p class="mb-8 max-w-2xl text-(--b-text) leading-loose">{{ $item['quote'] }}</p>
            <div class="-mb-2">
              <div class="inline-flex w-full md:w-auto md:mr-2 mb-2">
                <div class="flex items-center h-12 pl-2 pr-6 bg-(--b-accent)/10 border-2 border-(--b-accent) rounded-full">
                  <div class="flex mr-2 w-8 h-8 items-center justify-center bg-(--b-background) rounded-full text-(--b-accent)">
                    <svg width="11" height="11" viewbox="0 0 11 11" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M10.016 6.366H6.38V10.092H4.472V6.366H0.836V4.638H4.472V0.911999H6.38V4.638H10.016V6.366Z" fill="currentColor"></path>
                    </svg>
                  </div>
                  <span class="text-(--b-accent) font-heading font-medium">{{ $item['text'] }}</span>
                </div>
              </div>
              <div class="inline-flex w-full md:w-auto md:mr-2 mb-2">
                <div class="flex items-center h-12 pl-2 pr-6 bg-(--b-accent)/10 border-2 border-(--b-accent) rounded-full">
                  <div class="flex mr-2 w-8 h-8 items-center justify-center bg-(--b-background) rounded-full text-(--b-accent)">
                    <svg width="11" height="11" viewbox="0 0 11 11" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M10.016 6.366H6.38V10.092H4.472V6.366H0.836V4.638H4.472V0.911999H6.38V4.638H10.016V6.366Z" fill="currentColor"></path>
                    </svg>
                  </div>
                  <span class="text-(--b-accent) font-heading font-medium">{{ $item['text_2'] }}</span>
                </div>
              </div>
              <div class="inline-flex w-full md:w-auto mb-2">
                <div class="flex items-center h-12 pl-2 pr-6 bg-(--b-accent)/10 border-2 border-(--b-accent) rounded-full">
                  <div class="flex mr-2 w-8 h-8 items-center justify-center bg-(--b-background) rounded-full text-(--b-accent)">
                    <svg width="11" height="11" viewbox="0 0 11 11" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M10.016 6.366H6.38V10.092H4.472V6.366H0.836V4.638H4.472V0.911999H6.38V4.638H10.016V6.366Z" fill="currentColor"></path>
                    </svg>
                  </div>
                  <span class="text-(--b-accent) font-heading font-medium">{{ $item['text_3'] }}</span>
                </div>
              </div>
            </div>
          </div>
          <div class="w-full md:w-1/3 text-right">
            <p class="mb-8 text-sm text-(--b-text)">{{ $item['text_4'] }}</p>
          </div>
        </div>
      </div>
    </div>
    @endforeach
    @if ($elements['items'] && filled($data['items']))
    @foreach ($data['items'] as $item)
    <div class="mb-2 shadow-lg rounded-t-4xl rounded-b-4xl overflow-hidden">
      <div class="pt-3 pb-3 md:pb-1 px-4 md:px-16 bg-(--b-background)/40">
        <div class="flex flex-wrap items-center">
          @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'mr-6 w-full', 'placeholderClass' => 'mr-6 w-full aspect-[4/3]'])
          <h4 class="w-full md:w-auto text-xl font-heading font-medium text-(--b-heading)">{{ $item['title'] }}</h4>
          <div class="w-full md:w-px h-2 md:h-8 mx-8 bg-transparent md:bg-(--b-surface)"></div>
          <span class="mr-4 text-xl font-heading font-medium">{{ $item['text'] }}</span>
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
      </div>
      <div class="px-4 md:px-16 pt-8 pb-12 bg-(--b-background)">
        <div class="flex flex-wrap">
          <div class="w-full md:w-2/3 mb-6 md:mb-0">
            <p class="mb-8 max-w-2xl text-(--b-text) leading-loose">{{ $item['extra_text'] }}</p>
            <div class="-mb-2">
              <div class="inline-flex w-full md:w-auto md:mr-2 mb-2">
                <div class="flex items-center h-12 pl-2 pr-6 bg-(--b-accent)/10 border-2 border-(--b-accent) rounded-full">
                  <div class="flex mr-2 w-8 h-8 items-center justify-center bg-(--b-background) rounded-full text-(--b-accent)">
                    <svg width="11" height="11" viewbox="0 0 11 11" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M10.016 6.366H6.38V10.092H4.472V6.366H0.836V4.638H4.472V0.911999H6.38V4.638H10.016V6.366Z" fill="currentColor"></path>
                    </svg>
                  </div>
                  <span class="text-(--b-accent) font-heading font-medium">{{ $item['extra_text_2'] }}</span>
                </div>
              </div>
              <div class="inline-flex w-full md:w-auto md:mr-2 mb-2">
                <div class="flex items-center h-12 pl-2 pr-6 bg-(--b-accent)/10 border-2 border-(--b-accent) rounded-full">
                  <div class="flex mr-2 w-8 h-8 items-center justify-center bg-(--b-background) rounded-full text-(--b-accent)">
                    <svg width="11" height="11" viewbox="0 0 11 11" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M10.016 6.366H6.38V10.092H4.472V6.366H0.836V4.638H4.472V0.911999H6.38V4.638H10.016V6.366Z" fill="currentColor"></path>
                    </svg>
                  </div>
                  <span class="text-(--b-accent) font-heading font-medium">{{ $item['extra_text_3'] }}</span>
                </div>
              </div>
            </div>
          </div>
          <div class="w-full md:w-1/3 text-right">
            <p class="mb-8 text-sm text-(--b-text)">{{ $item['extra_text_4'] }}</p>
          </div>
        </div>
      </div>
    </div>
    @endforeach
    @endif
    @if ($elements['link_2'])
    <div class="text-center">
      @include('page-builder.partials.button', ['button' => $data['link_2'], 'class' => 'pb-btn inline-block w-full md:w-auto h-full py-4 px-10 leading-8 font-heading font-medium tracking-tighter text-xl'])
    </div>
    @endif
  </div>
</div>
