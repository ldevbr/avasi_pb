<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap items-end -mx-4 mb-12">
      <div class="w-full lg:w-2/3 xl:w-1/2 px-4 mb-16 lg:mb-0">
        <div>
          @if ($elements['badge'] && filled($data['badge']))
          <div class="text-sm mb-2 font-semibold text-(--b-heading) uppercase">{{ $data['badge'] }}</div>
          @endif
          <h1 class="font-heading text-3xl sm:text-4xl text-(--b-heading)">{{ $data['title'] }}</h1>
        </div>
      </div>
      <div class="w-full lg:w-1/3 xl:w-1/2 px-4">
        <div class="flex items-center justify-end">
            <span class="group inline-flex items-center justify-center w-4 h-4 mr-2 rounded-full border border-(--b-text)/20">
                <div class="w-1 h-1 rounded-full"></div>
            </span>
            <span class="group inline-flex items-center justify-center w-4 h-4 mr-2 rounded-full border border-transparent">
                <div class="w-1 h-1 rounded-full bg-(--b-heading) text-(--b-background)"></div>
            </span>
            <span class="group inline-flex items-center justify-center w-4 h-4 mr-2 rounded-full border border-transparent">
                <div class="w-1 h-1 rounded-full bg-(--b-heading) text-(--b-background)"></div>
            </span>
            <span class="inline-block ml-12">
                <svg width="15" height="26" viewbox="0 0 15 26" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M1.66663 1.33325L13.3333 12.9999L1.66663 24.6666" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
            </span>
        </div>
      </div>
    </div>
    <div class="max-w-md md:max-w-5xl mx-auto">
        <div class="overflow-hidden">
            <div class="flex -m-5 overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
                @foreach ($data['testimonials'] as $item)
                <div class="shrink-0 w-full p-5 snap-start">
                    <div class="flex flex-wrap -mx-4">
                      <div class="w-full md:w-1/2 px-4 mb-8 md:mb-0">
                        <div class="p-10 pb-6 bg-(--b-surface) rounded-md">
                          <svg width="24" height="16" viewbox="0 0 24 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M0.959961 16C2.41063 14.72 3.62663 13.3973 4.60796 12.032C5.58929 10.624 6.22929 9.30133 6.52796 8.064H6.39996C5.20529 8.064 4.28796 7.68 3.64796 6.912C3.00796 6.144 2.68796 5.26933 2.68796 4.288V3.904C2.68796 2.79467 3.05063 1.87733 3.77596 1.152C4.50129 0.384 5.46129 0 6.65596 0C7.89329 0 8.85329 0.405333 9.53596 1.216C10.2613 2.02667 10.624 3.008 10.624 4.16V4.736C10.624 5.67467 10.4533 6.656 10.112 7.68C9.77063 8.704 9.3013 9.728 8.70396 10.752C8.1493 11.776 7.46663 12.736 6.65596 13.632C5.88796 14.528 5.05596 15.3173 4.15996 16H0.959961ZM13.376 16C14.8266 14.72 16.0426 13.3973 17.024 12.032C18.0053 10.624 18.6453 9.30133 18.944 8.064H18.816C17.6213 8.064 16.704 7.68 16.064 6.912C15.424 6.144 15.104 5.26933 15.104 4.288V3.904C15.104 2.79467 15.4666 1.87733 16.192 1.152C16.9173 0.384 17.8773 0 19.072 0C20.3093 0 21.2693 0.405333 21.952 1.216C22.6773 2.02667 23.04 3.008 23.04 4.16V4.736C23.04 5.67467 22.8693 6.656 22.528 7.68C22.1866 8.704 21.7173 9.728 21.12 10.752C20.5653 11.776 19.8826 12.736 19.072 13.632C18.304 14.528 17.472 15.3173 16.576 16H13.376Z" fill="currentColor"></path>
                          </svg>
                          <h3 class="font-heading text-lg mt-2 mb-6 text-(--b-heading)">{{ $item['quote'] }}</h3>
                          <div class="flex items-center mb-6 sm:mb-0">
                            @include('page-builder.partials.image', ['image' => $item['avatar'], 'class' => 'h-8 w-8 rounded-full mr-6', 'placeholderClass' => 'h-8 w-8 rounded-full mr-6 size-10'])
                            <div>
                              <h4 class="text-sm font-medium text-(--b-heading)">{{ $item['name'] }}</h4>
                              <span class="text-sm text-(--b-text)">{{ $item['role'] }}</span>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="w-full md:w-1/2 px-4">
                        <div class="p-10 pb-6 bg-(--b-surface) rounded-md">
                          <svg width="24" height="16" viewbox="0 0 24 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M0.959961 16C2.41063 14.72 3.62663 13.3973 4.60796 12.032C5.58929 10.624 6.22929 9.30133 6.52796 8.064H6.39996C5.20529 8.064 4.28796 7.68 3.64796 6.912C3.00796 6.144 2.68796 5.26933 2.68796 4.288V3.904C2.68796 2.79467 3.05063 1.87733 3.77596 1.152C4.50129 0.384 5.46129 0 6.65596 0C7.89329 0 8.85329 0.405333 9.53596 1.216C10.2613 2.02667 10.624 3.008 10.624 4.16V4.736C10.624 5.67467 10.4533 6.656 10.112 7.68C9.77063 8.704 9.3013 9.728 8.70396 10.752C8.1493 11.776 7.46663 12.736 6.65596 13.632C5.88796 14.528 5.05596 15.3173 4.15996 16H0.959961ZM13.376 16C14.8266 14.72 16.0426 13.3973 17.024 12.032C18.0053 10.624 18.6453 9.30133 18.944 8.064H18.816C17.6213 8.064 16.704 7.68 16.064 6.912C15.424 6.144 15.104 5.26933 15.104 4.288V3.904C15.104 2.79467 15.4666 1.87733 16.192 1.152C16.9173 0.384 17.8773 0 19.072 0C20.3093 0 21.2693 0.405333 21.952 1.216C22.6773 2.02667 23.04 3.008 23.04 4.16V4.736C23.04 5.67467 22.8693 6.656 22.528 7.68C22.1866 8.704 21.7173 9.728 21.12 10.752C20.5653 11.776 19.8826 12.736 19.072 13.632C18.304 14.528 17.472 15.3173 16.576 16H13.376Z" fill="currentColor"></path>
                          </svg>
                          <h3 class="font-heading text-lg mt-2 mb-6 text-(--b-heading)">{{ $item['text'] }}</h3>
                          <div class="flex items-center mb-6 sm:mb-0">
                            @include('page-builder.partials.image', ['image' => $item['avatar_2'], 'class' => 'h-8 w-8 rounded-full mr-6', 'placeholderClass' => 'h-8 w-8 rounded-full mr-6 size-10'])
                            <div>
                              <h4 class="text-sm font-medium text-(--b-heading)">{{ $item['text_2'] }}</h4>
                              <span class="text-sm text-(--b-text)">{{ $item['text_3'] }}</span>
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
