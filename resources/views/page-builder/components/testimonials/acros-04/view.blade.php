<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="p-4 sm:p-8 rounded-md">
        <div class="overflow-hidden">
            <div class="flex -m-5 overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
                <div class="shrink-0 w-full p-5 snap-start">
                    <div class="flex flex-wrap items-center -mx-4">
                      @if ($elements['image'])
                      <div class="w-full lg:w-1/3 px-4 mb-16 lg:mb-0">
                        @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'block w-full h-112 mx-auto rounded-sm object-cover object-top', 'placeholderClass' => 'block w-full h-112 mx-auto rounded-sm object-cover object-top'])
                      </div>
                      @endif
                      <div class="w-full lg:w-2/3 px-4">
                        <div class="max-w-2xl mx-auto">
                          <svg width="24" height="16" viewbox="0 0 24 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M0.959961 16C2.41063 14.72 3.62663 13.3973 4.60796 12.032C5.58929 10.624 6.22929 9.30133 6.52796 8.064H6.39996C5.20529 8.064 4.28796 7.68 3.64796 6.912C3.00796 6.144 2.68796 5.26933 2.68796 4.288V3.904C2.68796 2.79467 3.05063 1.87733 3.77596 1.152C4.50129 0.384 5.46129 0 6.65596 0C7.89329 0 8.85329 0.405333 9.53596 1.216C10.2613 2.02667 10.624 3.008 10.624 4.16V4.736C10.624 5.67467 10.4533 6.656 10.112 7.68C9.77063 8.704 9.3013 9.728 8.70396 10.752C8.1493 11.776 7.46663 12.736 6.65596 13.632C5.88796 14.528 5.05596 15.3173 4.15996 16H0.959961ZM13.376 16C14.8266 14.72 16.0426 13.3973 17.024 12.032C18.0053 10.624 18.6453 9.30133 18.944 8.064H18.816C17.6213 8.064 16.704 7.68 16.064 6.912C15.424 6.144 15.104 5.26933 15.104 4.288V3.904C15.104 2.79467 15.4666 1.87733 16.192 1.152C16.9173 0.384 17.8773 0 19.072 0C20.3093 0 21.2693 0.405333 21.952 1.216C22.6773 2.02667 23.04 3.008 23.04 4.16V4.736C23.04 5.67467 22.8693 6.656 22.528 7.68C22.1866 8.704 21.7173 9.728 21.12 10.752C20.5653 11.776 19.8826 12.736 19.072 13.632C18.304 14.528 17.472 15.3173 16.576 16H13.376Z" fill="currentColor"></path>
                          </svg>
                          <h3 class="font-heading text-2xl md:text-3xl mt-2 mb-6 text-(--b-heading)">{{ $data['title'] }}</h3>
                          @if ($elements['subtitle'] && filled($data['subtitle']))
                          <p class="max-w-md text-lg leading-8 mb-10">{{ $data['subtitle'] }}</p>
                          @endif
                          <div class="sm:flex items-center justify-between">
                            <div class="flex items-center mb-6 sm:mb-0">
                              @if ($elements['image_2'])
                              @include('page-builder.partials.image', ['image' => $data['image_2'], 'class' => 'rounded-full mr-6 w-full', 'placeholderClass' => 'rounded-full mr-6 w-full aspect-[4/3]'])
                              @endif
                              <div>
                                @if ($elements['extra_text'] && filled($data['extra_text']))
                                <h4 class="font-heading font-medium mb-1 text-(--b-heading)">{{ $data['extra_text'] }}</h4>
                                @endif
                                @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
                                <span class="text-(--b-text)">{{ $data['extra_text_2'] }}</span>
                                @endif
                              </div>
                            </div>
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
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                </div>
                <div class="shrink-0 w-full p-5 snap-start">
                    <div class="flex flex-wrap items-center -mx-4">
                      @if ($elements['image_3'])
                      <div class="w-full lg:w-1/3 px-4 mb-16 lg:mb-0">
                        @include('page-builder.partials.image', ['image' => $data['image_3'], 'class' => 'block w-full h-112 mx-auto rounded-sm object-cover object-top', 'placeholderClass' => 'block w-full h-112 mx-auto rounded-sm object-cover object-top'])
                      </div>
                      @endif
                      <div class="w-full lg:w-2/3 px-4">
                        <div class="max-w-2xl mx-auto">
                          <svg width="24" height="16" viewbox="0 0 24 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M0.959961 16C2.41063 14.72 3.62663 13.3973 4.60796 12.032C5.58929 10.624 6.22929 9.30133 6.52796 8.064H6.39996C5.20529 8.064 4.28796 7.68 3.64796 6.912C3.00796 6.144 2.68796 5.26933 2.68796 4.288V3.904C2.68796 2.79467 3.05063 1.87733 3.77596 1.152C4.50129 0.384 5.46129 0 6.65596 0C7.89329 0 8.85329 0.405333 9.53596 1.216C10.2613 2.02667 10.624 3.008 10.624 4.16V4.736C10.624 5.67467 10.4533 6.656 10.112 7.68C9.77063 8.704 9.3013 9.728 8.70396 10.752C8.1493 11.776 7.46663 12.736 6.65596 13.632C5.88796 14.528 5.05596 15.3173 4.15996 16H0.959961ZM13.376 16C14.8266 14.72 16.0426 13.3973 17.024 12.032C18.0053 10.624 18.6453 9.30133 18.944 8.064H18.816C17.6213 8.064 16.704 7.68 16.064 6.912C15.424 6.144 15.104 5.26933 15.104 4.288V3.904C15.104 2.79467 15.4666 1.87733 16.192 1.152C16.9173 0.384 17.8773 0 19.072 0C20.3093 0 21.2693 0.405333 21.952 1.216C22.6773 2.02667 23.04 3.008 23.04 4.16V4.736C23.04 5.67467 22.8693 6.656 22.528 7.68C22.1866 8.704 21.7173 9.728 21.12 10.752C20.5653 11.776 19.8826 12.736 19.072 13.632C18.304 14.528 17.472 15.3173 16.576 16H13.376Z" fill="currentColor"></path>
                          </svg>
                          @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
                          <h3 class="font-heading text-2xl md:text-3xl mt-2 mb-6 text-(--b-heading)">{{ $data['extra_text_3'] }}</h3>
                          @endif
                          @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
                          <p class="max-w-md text-lg leading-8 mb-10">{{ $data['extra_text_4'] }}</p>
                          @endif
                          <div class="sm:flex items-center justify-between">
                            <div class="flex items-center mb-6 sm:mb-0">
                              @if ($elements['image_4'])
                              @include('page-builder.partials.image', ['image' => $data['image_4'], 'class' => 'rounded-full mr-6 w-full', 'placeholderClass' => 'rounded-full mr-6 w-full aspect-[4/3]'])
                              @endif
                              <div>
                                @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
                                <h4 class="font-heading font-medium mb-1 text-(--b-heading)">{{ $data['extra_text_5'] }}</h4>
                                @endif
                                @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
                                <span class="text-(--b-text)">{{ $data['extra_text_6'] }}</span>
                                @endif
                              </div>
                            </div>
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
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                </div>
                <div class="shrink-0 w-full p-5 snap-start">
                    <div class="flex flex-wrap items-center -mx-4">
                      @if ($elements['image_5'])
                      <div class="w-full lg:w-1/3 px-4 mb-16 lg:mb-0">
                        @include('page-builder.partials.image', ['image' => $data['image_5'], 'class' => 'block w-full h-112 mx-auto rounded-sm object-cover object-top', 'placeholderClass' => 'block w-full h-112 mx-auto rounded-sm object-cover object-top'])
                      </div>
                      @endif
                      <div class="w-full lg:w-2/3 px-4">
                        <div class="max-w-2xl mx-auto">
                          <svg width="24" height="16" viewbox="0 0 24 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M0.959961 16C2.41063 14.72 3.62663 13.3973 4.60796 12.032C5.58929 10.624 6.22929 9.30133 6.52796 8.064H6.39996C5.20529 8.064 4.28796 7.68 3.64796 6.912C3.00796 6.144 2.68796 5.26933 2.68796 4.288V3.904C2.68796 2.79467 3.05063 1.87733 3.77596 1.152C4.50129 0.384 5.46129 0 6.65596 0C7.89329 0 8.85329 0.405333 9.53596 1.216C10.2613 2.02667 10.624 3.008 10.624 4.16V4.736C10.624 5.67467 10.4533 6.656 10.112 7.68C9.77063 8.704 9.3013 9.728 8.70396 10.752C8.1493 11.776 7.46663 12.736 6.65596 13.632C5.88796 14.528 5.05596 15.3173 4.15996 16H0.959961ZM13.376 16C14.8266 14.72 16.0426 13.3973 17.024 12.032C18.0053 10.624 18.6453 9.30133 18.944 8.064H18.816C17.6213 8.064 16.704 7.68 16.064 6.912C15.424 6.144 15.104 5.26933 15.104 4.288V3.904C15.104 2.79467 15.4666 1.87733 16.192 1.152C16.9173 0.384 17.8773 0 19.072 0C20.3093 0 21.2693 0.405333 21.952 1.216C22.6773 2.02667 23.04 3.008 23.04 4.16V4.736C23.04 5.67467 22.8693 6.656 22.528 7.68C22.1866 8.704 21.7173 9.728 21.12 10.752C20.5653 11.776 19.8826 12.736 19.072 13.632C18.304 14.528 17.472 15.3173 16.576 16H13.376Z" fill="currentColor"></path>
                          </svg>
                          @if ($elements['extra_text_7'] && filled($data['extra_text_7']))
                          <h3 class="font-heading text-2xl md:text-3xl mt-2 mb-6 text-(--b-heading)">{{ $data['extra_text_7'] }}</h3>
                          @endif
                          @if ($elements['extra_text_8'] && filled($data['extra_text_8']))
                          <p class="max-w-md text-lg leading-8 mb-10">{{ $data['extra_text_8'] }}</p>
                          @endif
                          <div class="sm:flex items-center justify-between">
                            <div class="flex items-center mb-6 sm:mb-0">
                              @if ($elements['image_6'])
                              @include('page-builder.partials.image', ['image' => $data['image_6'], 'class' => 'rounded-full mr-6 w-full', 'placeholderClass' => 'rounded-full mr-6 w-full aspect-[4/3]'])
                              @endif
                              <div>
                                @if ($elements['extra_text_9'] && filled($data['extra_text_9']))
                                <h4 class="font-heading font-medium mb-1 text-(--b-heading)">{{ $data['extra_text_9'] }}</h4>
                                @endif
                                @if ($elements['extra_text_10'] && filled($data['extra_text_10']))
                                <span class="text-(--b-text)">{{ $data['extra_text_10'] }}</span>
                                @endif
                              </div>
                            </div>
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
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
  </div>
</div>
