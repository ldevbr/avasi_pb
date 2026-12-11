<div class="relative overflow-hidden overflow-x-clip">
    <div class="flex justify-center relative mb-14">
        <div class="hidden xl:block shrink-0">
          <div class="rounded-xl pt-24 pb-20 h-full relative">
            @if ($elements['background'] && ($backgroundUrl = $pb->image($data['background'])))
            <img src="{{ $backgroundUrl }}" alt="" class="absolute right-0 top-0 w-full h-full object-cover rounded-xl" aria-hidden="true">
            <div class="absolute inset-0 bg-(--b-background)/60" aria-hidden="true"></div>
            @endif
            <div class="max-w-xl relative z-10 flex flex-col items-start px-8 lg:px-24">
              @if ($elements['badge'] && filled($data['badge']))
              <div class="px-4 py-1 rounded-full bg-(--b-heading) uppercase text-(--b-background) text-xs font-bold tracking-widest font-heading mb-7">{{ $data['badge'] }}</div>
              @endif
              <h1 class="text-(--b-heading) font-semibold text-4xl mb-4">{{ $data['title'] }}</h1>
              @if ($elements['subtitle'] && filled($data['subtitle']))
              <p class="text-(--b-text) text-sm mb-6">{{ $data['subtitle'] }}</p>
              @endif
              @if ($elements['extra_text'] && filled($data['extra_text']))
              <h2 class="text-(--b-heading) font-heading text-4xl font-semibold mb-6">{{ $data['extra_text'] }}</h2>
              @endif
              @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn py-3 px-4 text-center text-sm font-medium'])
            </div>
          </div>
        </div>
        <div class="xl:shrink-0 w-full max-w-6xl px-4 md:px-12 xl:px-4 xl:mx-24 relative">
            <div class="sm:hidden absolute -bottom-8 left-0 -mb-6 w-full">
                <div class="flex w-full justify-center">
                  <span class="group inline-block mr-4">
                    <div class="h-12 w-12 flex items-center justify-center bg-(--b-heading) rounded-full group-hover:bg-(--b-accent) transition duration-200 text-(--b-background)">
                      <div class="text-(--b-background) group-hover:text-(--b-background)/50 transition duration-200">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewbox="0 0 24 24" fill="none">
                          <path d="M8.5002 12.8L14.2002 18.4C14.6002 18.8 15.2002 18.8 15.6002 18.4C16.0002 18 16.0002 17.4 15.6002 17L10.7002 12L15.6002 7C16.0002 6.6 16.0002 6 15.6002 5.6C15.4002 5.4 15.2002 5.3 14.9002 5.3C14.6002 5.3 14.4002 5.4 14.2002 5.6L8.5002 11.2C8.1002 11.7 8.1002 12.3 8.5002 12.8C8.5002 12.7 8.5002 12.7 8.5002 12.8Z" fill="currentColor"></path>
                        </svg>
                      </div>
                    </div>
                  </span>
                  <span class="group inline-block">
                    <div class="w-12 h-12 flex items-center justify-center bg-(--b-heading) rounded-full group-hover:bg-(--b-accent) transition duration-200 text-(--b-background)">
                      <div class="text-(--b-background) group-hover:text-(--b-background)/50 transition duration-200">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewbox="0 0 24 24" fill="none">
                          <path d="M15.5397 11.29L9.87974 5.64C9.78677 5.54627 9.67617 5.47188 9.55431 5.42111C9.43246 5.37034 9.30175 5.3442 9.16974 5.3442C9.03773 5.3442 8.90702 5.37034 8.78516 5.42111C8.6633 5.47188 8.5527 5.54627 8.45974 5.64C8.27349 5.82736 8.16895 6.08081 8.16895 6.345C8.16895 6.60918 8.27349 6.86264 8.45974 7.05L13.4097 12.05L8.45974 17C8.27349 17.1874 8.16895 17.4408 8.16895 17.705C8.16895 17.9692 8.27349 18.2226 8.45974 18.41C8.55235 18.5045 8.6628 18.5797 8.78467 18.6312C8.90655 18.6826 9.03743 18.7094 9.16974 18.71C9.30204 18.7094 9.43293 18.6826 9.5548 18.6312C9.67668 18.5797 9.78712 18.5045 9.87974 18.41L15.5397 12.76C15.6412 12.6664 15.7223 12.5527 15.7777 12.4262C15.8331 12.2997 15.8617 12.1631 15.8617 12.025C15.8617 11.8869 15.8331 11.7503 15.7777 11.6238C15.7223 11.4973 15.6412 11.3836 15.5397 11.29Z" fill="currentColor"></path>
                        </svg>
                      </div>
                    </div>
                  </span>
                </div>
              </div>
              <span class="hidden sm:block group z-50 absolute -left-7 top-1/2 transform -translate-y-1/2">
                <div class="h-16 w-16 flex items-center justify-center bg-(--b-heading) rounded-full group-hover:bg-(--b-accent) transition duration-200 text-(--b-background)">
                  <div class="text-(--b-background) group-hover:text-(--b-background)/50 transition duration-200">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewbox="0 0 24 24" fill="none">
                      <path d="M8.5002 12.8L14.2002 18.4C14.6002 18.8 15.2002 18.8 15.6002 18.4C16.0002 18 16.0002 17.4 15.6002 17L10.7002 12L15.6002 7C16.0002 6.6 16.0002 6 15.6002 5.6C15.4002 5.4 15.2002 5.3 14.9002 5.3C14.6002 5.3 14.4002 5.4 14.2002 5.6L8.5002 11.2C8.1002 11.7 8.1002 12.3 8.5002 12.8C8.5002 12.7 8.5002 12.7 8.5002 12.8Z" fill="currentColor"></path>
                    </svg>
                  </div>
                </div>
              </span>
              <span class="hidden sm:block group z-50 absolute -right-7 top-1/2 transform -translate-y-1/2">
                <div class="h-16 w-16 flex items-center justify-center bg-(--b-heading) rounded-full group-hover:bg-(--b-accent) transition duration-200 text-(--b-background)">
                  <div class="text-(--b-background) group-hover:text-(--b-background)/50 transition duration-200">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewbox="0 0 24 24" fill="none">
                      <path d="M15.5397 11.29L9.87974 5.64C9.78677 5.54627 9.67617 5.47188 9.55431 5.42111C9.43246 5.37034 9.30175 5.3442 9.16974 5.3442C9.03773 5.3442 8.90702 5.37034 8.78516 5.42111C8.6633 5.47188 8.5527 5.54627 8.45974 5.64C8.27349 5.82736 8.16895 6.08081 8.16895 6.345C8.16895 6.60918 8.27349 6.86264 8.45974 7.05L13.4097 12.05L8.45974 17C8.27349 17.1874 8.16895 17.4408 8.16895 17.705C8.16895 17.9692 8.27349 18.2226 8.45974 18.41C8.55235 18.5045 8.6628 18.5797 8.78467 18.6312C8.90655 18.6826 9.03743 18.7094 9.16974 18.71C9.30204 18.7094 9.43293 18.6826 9.5548 18.6312C9.67668 18.5797 9.78712 18.5045 9.87974 18.41L15.5397 12.76C15.6412 12.6664 15.7223 12.5527 15.7777 12.4262C15.8331 12.2997 15.8617 12.1631 15.8617 12.025C15.8617 11.8869 15.8331 11.7503 15.7777 11.6238C15.7223 11.4973 15.6412 11.3836 15.5397 11.29Z" fill="currentColor"></path>
                    </svg>
                  </div>
                </div>
              </span>
              @if ($elements['items'] && filled($data['items']))
              <div class="overflow-hidden">
                <div class="flex -m-5 overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
                    @foreach ($data['items'] as $item)
                    <div class="shrink-0 w-full p-5 snap-start">
                        <div class="rounded-xl pt-24 pb-20 relative h-full">
                          @if ($elements['background_2'] && ($background2Url = $pb->image($data['background_2'])))
                          <img src="{{ $background2Url }}" alt="" class="absolute right-0 top-0 w-full h-full object-cover rounded-xl" aria-hidden="true">
                          <div class="absolute inset-0 bg-(--b-background)/60" aria-hidden="true"></div>
                          @endif
                          <div class="max-w-sm sm:max-w-xl relative z-10 flex flex-col items-start px-8 sm:px-24">
                            <div class="px-4 py-1 rounded-full bg-(--b-heading) uppercase text-(--b-background) text-xs font-bold tracking-widest font-heading mb-7">{{ $item['title'] }}</div>
                            <h1 class="text-(--b-heading) font-semibold text-4xl mb-4">{{ $item['text'] }}</h1>
                            <p class="text-(--b-text) text-sm mb-6">{{ $item['extra_text'] }}</p>
                            <h2 class="text-(--b-heading) font-heading text-2xl lg:text-4xl font-semibold mb-6">{{ $item['extra_text_2'] }}</h2>
                            @include('page-builder.partials.button', ['button' => $item['button'], 'class' => 'pb-btn py-3 px-4 text-center text-sm font-medium'])
                          </div>
                        </div>
                    </div>
                    @endforeach
                    </div>
            </div>
              @endif
        </div>
        <div class="hidden xl:block shrink-0">
          <div class="rounded-xl pt-24 pb-20 h-full relative">
            @if ($elements['background_3'] && ($background3Url = $pb->image($data['background_3'])))
            <img src="{{ $background3Url }}" alt="" class="absolute right-0 top-0 w-full h-full object-cover rounded-xl" aria-hidden="true">
            <div class="absolute inset-0 bg-(--b-background)/60" aria-hidden="true"></div>
            @endif
            <div class="max-w-xl relative z-10 flex flex-col items-start px-8 lg:px-24">
              @if ($elements['note'] && filled($data['note']))
              <div class="px-4 py-1 rounded-full bg-(--b-heading) uppercase text-(--b-background) text-xs font-bold tracking-widest font-heading mb-7">{{ $data['note'] }}</div>
              @endif
              @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
              <h1 class="text-(--b-heading) font-semibold text-4xl mb-4">{{ $data['extra_text_2'] }}</h1>
              @endif
              @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
              <p class="text-(--b-text) text-sm mb-6">{{ $data['extra_text_3'] }}</p>
              @endif
              @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
              <h2 class="text-(--b-heading) font-heading text-4xl font-semibold mb-6">{{ $data['extra_text_4'] }}</h2>
              @endif
              @if ($elements['secondary_button'])
              @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn py-3 px-4 text-center text-sm font-medium'])
              @endif
            </div>
          </div>
        </div>
      </div>
  @if ($elements['items_2'] && filled($data['items_2']))
  <div class="container mx-auto px-4">
    <div class="flex items-center flex-wrap -mx-4 pb-6">
      @foreach ($data['items_2'] as $item)
      <div class="w-full sm:w-1/2 lg:w-1/4 p-4">
        <div class="flex items-center lg:justify-center gap-4">
          <div class="shrink-0 bg-(--b-accent) w-12 h-12 rounded-full flex items-center justify-center">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewbox="0 0 24 24" fill="none">
              <path d="M1 12.5V17.5C1 17.7652 1.10536 18.0196 1.29289 18.2071C1.48043 18.3946 1.73478 18.5 2 18.5H3C3 19.2956 3.31607 20.0587 3.87868 20.6213C4.44129 21.1839 5.20435 21.5 6 21.5C6.79565 21.5 7.55871 21.1839 8.12132 20.6213C8.68393 20.0587 9 19.2956 9 18.5H15C15 19.2956 15.3161 20.0587 15.8787 20.6213C16.4413 21.1839 17.2043 21.5 18 21.5C18.7956 21.5 19.5587 21.1839 20.1213 20.6213C20.6839 20.0587 21 19.2956 21 18.5H22C22.2652 18.5 22.5196 18.3946 22.7071 18.2071C22.8946 18.0196 23 17.7652 23 17.5V5.5C23 4.70435 22.6839 3.94129 22.1213 3.37868C21.5587 2.81607 20.7956 2.5 20 2.5H11C10.2043 2.5 9.44129 2.81607 8.87868 3.37868C8.31607 3.94129 8 4.70435 8 5.5V7.5H6C5.53426 7.5 5.07492 7.60844 4.65836 7.81672C4.24179 8.025 3.87944 8.32741 3.6 8.7L1.2 11.9C1.17075 11.9435 1.14722 11.9905 1.13 12.04L1.07 12.15C1.02587 12.2615 1.00216 12.3801 1 12.5ZM17 18.5C17 18.3022 17.0586 18.1089 17.1685 17.9444C17.2784 17.78 17.4346 17.6518 17.6173 17.5761C17.8 17.5004 18.0011 17.4806 18.1951 17.5192C18.3891 17.5578 18.5673 17.653 18.7071 17.7929C18.847 17.9327 18.9422 18.1109 18.9808 18.3049C19.0194 18.4989 18.9996 18.7 18.9239 18.8827C18.8482 19.0654 18.72 19.2216 18.5556 19.3315C18.3911 19.4414 18.1978 19.5 18 19.5C17.7348 19.5 17.4804 19.3946 17.2929 19.2071C17.1054 19.0196 17 18.7652 17 18.5ZM10 5.5C10 5.23478 10.1054 4.98043 10.2929 4.79289C10.4804 4.60536 10.7348 4.5 11 4.5H20C20.2652 4.5 20.5196 4.60536 20.7071 4.79289C20.8946 4.98043 21 5.23478 21 5.5V16.5H20.22C19.9388 16.1906 19.5961 15.9435 19.2138 15.7743C18.8315 15.6052 18.418 15.5178 18 15.5178C17.582 15.5178 17.1685 15.6052 16.7862 15.7743C16.4039 15.9435 16.0612 16.1906 15.78 16.5H10V5.5ZM8 11.5H4L5.2 9.9C5.29315 9.7758 5.41393 9.675 5.55279 9.60557C5.69164 9.53615 5.84475 9.5 6 9.5H8V11.5ZM5 18.5C5 18.3022 5.05865 18.1089 5.16853 17.9444C5.27841 17.78 5.43459 17.6518 5.61732 17.5761C5.80004 17.5004 6.00111 17.4806 6.19509 17.5192C6.38907 17.5578 6.56725 17.653 6.70711 17.7929C6.84696 17.9327 6.9422 18.1109 6.98078 18.3049C7.01937 18.4989 6.99957 18.7 6.92388 18.8827C6.84819 19.0654 6.72002 19.2216 6.55557 19.3315C6.39112 19.4414 6.19778 19.5 6 19.5C5.73478 19.5 5.48043 19.3946 5.29289 19.2071C5.10536 19.0196 5 18.7652 5 18.5ZM3 13.5H8V16.28C7.40983 15.7526 6.63513 15.4797 5.84469 15.5209C5.05425 15.5621 4.31212 15.914 3.78 16.5H3V13.5Z" fill="white"></path>
            </svg>
          </div>
          <div>
            <p class="text-(--b-text) font-semibold">{{ $item['title'] }}</p>
            <p class="text-(--b-text) text-sm font-medium">{{ $item['text'] }}</p>
          </div>
        </div>
      </div>
      @endforeach
      </div>
  </div>
  @endif
</div>
