<div class="relative overflow-x-clip">
  <div class="flex flex-wrap md:flex-nowrap">
    <div class="w-full md:max-w-xs pt-24 pb-12 md:pb-24 px-8 bg-(--b-heading) text-(--b-background)">
      <div class="mb-10 text-center">
        @if ($elements['image'])
        @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'block mb-16 mx-auto w-full', 'placeholderClass' => 'block mb-16 mx-auto w-full aspect-[4/3]'])
        @endif
        @if ($elements['badge'] && filled($data['badge']))
        <h3 class="mb-5 text-3xl font-heading font-medium text-(--b-heading)">{{ $data['badge'] }}</h3>
        @endif
        @if ($elements['extra_text'] && filled($data['extra_text']))
        <p class="text-xl text-(--b-accent) font-heading font-medium">{{ $data['extra_text'] }}</p>
        @endif
      </div>
      @if ($elements['items'] && filled($data['items']))
      <div class="mb-14 md:mb-24">
        @foreach ($data['items'] as $item)
        <div class="py-3 px-6">
          <h4 class="text-sm font-heading font-medium text-(--b-heading)">{{ $item['text'] }}</h4>
        </div>
        @endforeach
        </div>
      @endif
      @if ($elements['link'])
      <div class="text-center">@include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'pb-btn inline-block py-4 px-10 text-center leading-8 font-heading font-medium tracking-tighter text-xl'])</div>
      @endif
    </div>
    <div class="relative w-full md:w-auto pt-12 pb-24 md:pt-24 lg:pb-32 px-4 md:pr-0 md:pl-10 lg:pl-20 overflow-hidden">
      <div class="relative">
        <div class="flex mb-16 flex-wrap items-center justify-between">
          <div class="w-full lg:w-auto mb-12">
            @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
            <span class="text-xs text-(--b-heading) uppercase tracking-wide">{{ $data['extra_text_2'] }}</span>
            @endif
            <h1 class="mt-8 text-8xl md:text-9xl xl:text-9xl font-heading font-medium leading-tight text-(--b-heading)">{{ $data['title'] }}</h1>
          </div>
          @if ($elements['note'] && filled($data['note']))
          <div class="inline-block py-2 px-8 bg-(--b-heading)/10 rounded-full">
            <span class="text-xl font-heading font-medium underline text-(--b-background)/50">{{ $data['note'] }}</span>
          </div>
          @endif
        </div>
        <div class="sm:mb-12 lg:mb-24 overflow-hidden">
            <div class="flex -m-3 overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
              <div class="shrink-0 md:max-w-sm w-full p-3 snap-start">
                <div class="shadow-lg rounded-t-4xl rounded-b-4xl overflow-hidden">
                  <div class="py-4 px-8 bg-(--b-accent)">
                    <div class="flex items-center">
                      @if ($elements['image_2'])
                      @include('page-builder.partials.image', ['image' => $data['image_2'], 'class' => 'mr-6 w-full', 'placeholderClass' => 'mr-6 w-full aspect-[4/3]'])
                      @endif
                      @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
                      <h4 class="mr-auto text-lg font-heading font-medium text-(--b-button-text)">{{ $data['extra_text_3'] }}</h4>
                      @endif
                      @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
                      <span class="pl-1 text-sm text-(--b-button-text)/80 font-medium">{{ $data['extra_text_4'] }}</span>
                      @endif
                    </div>
                  </div>
                  <div class="p-8 bg-(--b-heading) overflow-hidden text-(--b-background)">
                    @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
                    <p class="mb-6 text-sm text-(--b-background)/70 leading-loose">{{ $data['extra_text_5'] }}</p>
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
                        <span class="inline-block text-(--b-background)/70">
                          <svg width="20" height="20" viewbox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M20 7.91677H12.4167L10 0.416763L7.58333 7.91677H0L6.18335 12.3168L3.81668 19.5834L10 15.0834L16.1834 19.5834L13.8167 12.3168L20 7.91677Z" fill="currentColor"></path>
                          </svg>
                        </span>
                      </div>
                    </div>
                    @if ($elements['items_2'] && filled($data['items_2']))
                    <div class="-mb-2">
                      @foreach ($data['items_2'] as $item)
                      <div class="inline-flex items-center h-10 pl-1 pr-4 mb-2 bg-(--b-accent)/10 border-2 border-(--b-background)/20 rounded-full">
                        <div class="flex mr-2 w-6 h-6 items-center justify-center bg-(--b-heading) rounded-full text-(--b-accent)">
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
              @foreach ($data['testimonials'] as $item)
              <div class="shrink-0 md:max-w-sm w-full p-3 snap-start">
                <div class="shadow-lg rounded-t-4xl rounded-b-4xl overflow-hidden">
                  <div class="py-4 px-8 bg-(--b-accent)">
                    <div class="flex items-center">
                      @include('page-builder.partials.image', ['image' => $item['avatar'], 'class' => 'mr-6', 'placeholderClass' => 'mr-6 size-10 rounded-full'])
                      <h4 class="mr-auto text-lg font-heading font-medium text-(--b-button-text)">{{ $item['name'] }}</h4>
                      <span class="pl-1 text-sm text-(--b-button-text)/80 font-medium">{{ $item['role'] }}</span>
                    </div>
                  </div>
                  <div class="p-8 bg-(--b-heading) overflow-hidden text-(--b-background)">
                    <p class="mb-6 text-sm text-(--b-background)/70 leading-loose">{{ $item['quote'] }}</p>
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
                        <span class="inline-block text-(--b-background)/70">
                          <svg width="20" height="20" viewbox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M20 7.91677H12.4167L10 0.416763L7.58333 7.91677H0L6.18335 12.3168L3.81668 19.5834L10 15.0834L16.1834 19.5834L13.8167 12.3168L20 7.91677Z" fill="currentColor"></path>
                          </svg>
                        </span>
                      </div>
                    </div>
                    <div class="-mb-2">
                      @foreach ($pb->lines($item['features']) as $line)
                      <div class="inline-flex items-center h-10 pl-1 pr-4 mb-2 bg-(--b-accent)/10 border-2 border-(--b-background)/20 rounded-full">
                        <div class="flex mr-2 w-6 h-6 items-center justify-center bg-(--b-heading) rounded-full text-(--b-accent)">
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
              </div>
              @endforeach
              <div class="shrink-0 md:max-w-sm w-full p-3 snap-start">
                <div class="shadow-lg rounded-t-4xl rounded-b-4xl overflow-hidden">
                  <div class="py-4 px-8 bg-(--b-accent)">
                    <div class="flex items-center">
                      @if ($elements['image_3'])
                      @include('page-builder.partials.image', ['image' => $data['image_3'], 'class' => 'mr-6 w-full', 'placeholderClass' => 'mr-6 w-full aspect-[4/3]'])
                      @endif
                      @if ($elements['extra_text_7'] && filled($data['extra_text_7']))
                      <h4 class="mr-auto text-lg font-heading font-medium text-(--b-button-text)">{{ $data['extra_text_7'] }}</h4>
                      @endif
                      @if ($elements['extra_text_8'] && filled($data['extra_text_8']))
                      <span class="pl-1 text-sm text-(--b-button-text)/80 font-medium">{{ $data['extra_text_8'] }}</span>
                      @endif
                    </div>
                  </div>
                  <div class="p-8 bg-(--b-heading) overflow-hidden text-(--b-background)">
                    @if ($elements['extra_text_9'] && filled($data['extra_text_9']))
                    <p class="mb-6 text-sm text-(--b-background)/70 leading-loose">{{ $data['extra_text_9'] }}</p>
                    @endif
                    <div class="flex mb-8 items-center">
                      @if ($elements['extra_text_10'] && filled($data['extra_text_10']))
                      <span class="mr-6 text-xl font-heading font-medium">{{ $data['extra_text_10'] }}</span>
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
                        <span class="inline-block text-(--b-background)/70">
                          <svg width="20" height="20" viewbox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M20 7.91677H12.4167L10 0.416763L7.58333 7.91677H0L6.18335 12.3168L3.81668 19.5834L10 15.0834L16.1834 19.5834L13.8167 12.3168L20 7.91677Z" fill="currentColor"></path>
                          </svg>
                        </span>
                      </div>
                    </div>
                    <div class="-mb-2">
                      <div class="inline-flex items-center h-10 pl-1 pr-4 mb-2 bg-(--b-accent)/10 border-2 border-(--b-background)/20 rounded-full">
                        <div class="flex mr-2 w-6 h-6 items-center justify-center bg-(--b-heading) rounded-full text-(--b-accent)">
                          <svg width="11" height="11" viewbox="0 0 11 11" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M10.016 6.366H6.38V10.092H4.472V6.366H0.836V4.638H4.472V0.911999H6.38V4.638H10.016V6.366Z" fill="currentColor"></path>
                          </svg>
                        </div>
                        @if ($elements['extra_text_11'] && filled($data['extra_text_11']))
                        <span class="text-xs text-(--b-accent) font-heading font-medium">{{ $data['extra_text_11'] }}</span>
                        @endif
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              </div>
        </div>
        <div class="relative w-full mb-16">
          <div class="hidden lg:block h-1 mx-auto">
            <div class="bg-(--b-heading) h-1/2 w-64 xl:w-80 mx-auto rounded-full text-(--b-background)">
              <div class="h-full bg-(--b-accent) w-1/4 rounded-full"></div>
            </div>
          </div>
          <div class="flex justify-center lg:absolute md:pr-4 bottom-0 right-0 lg:transform translate-y-1/2">
            <span class="inline-flex w-16 h-14 mr-2 items-center justify-center bg-(--b-heading) hover:shadow-sm rounded-full text-(--b-background)">
              <svg width="8" height="12" viewbox="0 0 8 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M7.21015 10.4594C7.59662 10.8128 7.59662 11.3841 7.21015 11.7349C6.82369 12.0871 6.19929 12.0897 5.81282 11.7349L0.289847 6.63794C-0.096617 6.28579 -0.096617 5.71584 0.289847 5.36108L5.81282 0.264109C6.19785 -0.0880364 6.82369 -0.0880363 7.21015 0.264109C7.59662 0.617558 7.59662 1.18882 7.21015 1.53966L2.68073 6.00147L7.21015 10.4594Z" fill="black"></path>
              </svg>
            </span>
            <span class="inline-flex w-16 h-14 items-center justify-center bg-(--b-heading) hover:shadow-sm rounded-full text-(--b-background)">
              <svg width="8" height="12" viewbox="0 0 8 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M0.289848 1.54064C-0.0966159 1.18719 -0.0966159 0.615929 0.289848 0.265087C0.676312 -0.0870581 1.30071 -0.0896664 1.68718 0.265087L7.21015 5.36206C7.59662 5.71421 7.59662 6.28416 7.21015 6.63892L1.68718 11.7359C1.30215 12.088 0.676312 12.088 0.289848 11.7359C-0.096616 11.3824 -0.096616 10.8112 0.289848 10.4603L4.81927 5.99853L0.289848 1.54064Z" fill="black"></path>
              </svg>
            </span>
          </div>
        </div>
        <div class="text-center">
          @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-block w-full md:w-auto h-full py-4 px-10 leading-8 font-heading font-medium tracking-tighter text-xl'])
        </div>
      </div>
    </div>
  </div>
</div>
