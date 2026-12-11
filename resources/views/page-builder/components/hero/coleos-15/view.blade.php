<div class="relative overflow-hidden overflow-x-clip">
  <div class="relative">
    <div class="relative">
      <div class="container mx-auto px-4">
        <div class="pt-24 pb-20 text-center sm:flex items-center justify-between gap-2">
          <span class="group hidden sm:inline-block">
            <div class="w-10 h-10 lg:h-16 lg:w-16 flex items-center justify-center bg-(--b-heading) rounded-full group-hover:bg-(--b-accent) transition duration-200 text-(--b-background)">
              <div class="text-(--b-background) group-hover:text-(--b-background)/50 transition duration-200">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewbox="0 0 24 24" fill="none">
                  <path d="M8.5002 12.8L14.2002 18.4C14.6002 18.8 15.2002 18.8 15.6002 18.4C16.0002 18 16.0002 17.4 15.6002 17L10.7002 12L15.6002 7C16.0002 6.6 16.0002 6 15.6002 5.6C15.4002 5.4 15.2002 5.3 14.9002 5.3C14.6002 5.3 14.4002 5.4 14.2002 5.6L8.5002 11.2C8.1002 11.7 8.1002 12.3 8.5002 12.8C8.5002 12.7 8.5002 12.7 8.5002 12.8Z" fill="currentColor"></path>
                </svg>
              </div>
            </div>
          </span>
          <div class="max-w-xs md:max-w-md lg:max-w-xl mx-auto">
            <div class="overflow-hidden">
                <div class="mb-8 flex -m-5 overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
                    <div class="shrink-0 w-full p-5 snap-start">
                        <h1 class="text-4xl md:text-5xl lg:text-6xl font-heading text-(--b-heading) font-semibold mb-8">{{ $data['title'] }}</h1>
                        @if ($elements['subtitle'] && filled($data['subtitle']))
                        <p class="max-w-md mx-auto mb-8 text-(--b-text) text-sm lg:text-base">{{ $data['subtitle'] }}</p>
                        @endif
                    </div>
                    <div class="shrink-0 w-full p-5 snap-start">
                        @if ($elements['extra_text'] && filled($data['extra_text']))
                        <h1 class="text-4xl md:text-5xl lg:text-6xl font-heading text-(--b-heading) font-semibold mb-8">{{ $data['extra_text'] }}</h1>
                        @endif
                        @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
                        <p class="max-w-md mx-auto mb-8 text-(--b-text) text-sm lg:text-base">{{ $data['extra_text_2'] }}</p>
                        @endif
                    </div>
                    <div class="shrink-0 w-full p-5 snap-start">
                        @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
                        <h1 class="text-4xl md:text-5xl lg:text-6xl font-heading text-(--b-heading) font-semibold mb-8">{{ $data['extra_text_3'] }}</h1>
                        @endif
                        @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
                        <p class="max-w-md mx-auto mb-8 text-(--b-text) text-sm lg:text-base">{{ $data['extra_text_4'] }}</p>
                        @endif
                    </div>
                    <div class="shrink-0 w-full p-5 snap-start">
                        @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
                        <h1 class="text-4xl md:text-5xl lg:text-6xl font-heading text-(--b-heading) font-semibold mb-8">{{ $data['extra_text_5'] }}</h1>
                        @endif
                        @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
                        <p class="max-w-md mx-auto mb-8 text-(--b-text) text-sm lg:text-base">{{ $data['extra_text_6'] }}</p>
                        @endif
                    </div>
                    <div class="shrink-0 w-full p-5 snap-start">
                        @if ($elements['extra_text_7'] && filled($data['extra_text_7']))
                        <h1 class="text-4xl md:text-5xl lg:text-6xl font-heading text-(--b-heading) font-semibold mb-8">{{ $data['extra_text_7'] }}</h1>
                        @endif
                        @if ($elements['extra_text_8'] && filled($data['extra_text_8']))
                        <p class="max-w-md mx-auto mb-8 text-(--b-text) text-sm lg:text-base">{{ $data['extra_text_8'] }}</p>
                        @endif
                    </div>
                </div>
            </div>
            <div class="flex items-center justify-center flex-wrap gap-6 mb-24">
              @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-flex h-12 py-1 px-6 items-center text-center text-sm font-medium'])
              @if ($elements['secondary_button'])
              <x-pb::button :pb="$pb" :button="$data['secondary_button']" class="flex items-center gap-2 group"><x-slot:before><div class="text-(--b-heading) transition duration-200"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewbox="0 0 20 20" fill="none"><path d="M4.16699 10H15.8337" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path><path d="M16.6663 10C16.6664 10.0826 16.6508 10.1643 16.6203 10.2406C16.5898 10.3169 16.545 10.3862 16.4886 10.4445L11.8685 15.2326C11.7548 15.3504 11.6005 15.4167 11.4396 15.4167C11.2787 15.4167 11.1244 15.3504 11.0107 15.2326C10.8969 15.1147 10.833 14.9548 10.833 14.7881C10.833 14.6214 10.8969 14.4615 11.0107 14.3436L15.2019 10L11.0107 5.65641C10.8969 5.53853 10.833 5.37864 10.833 5.21193C10.833 5.04522 10.8969 4.88533 11.0107 4.76745C11.1244 4.64957 11.2787 4.58334 11.4396 4.58334C11.6005 4.58334 11.7547 4.64956 11.8685 4.76745L16.4886 9.55554C16.545 9.61384 16.5898 9.68312 16.6203 9.75939C16.6508 9.83567 16.6664 9.91744 16.6663 10Z" fill="currentColor"></path></svg></div></x-slot:before></x-pb::button>
              @endif
            </div>
            <div class="flex justify-center gap-3">
            </div>
          </div>
          <div class="sm:hidden flex mt-14 items-center justify-center">
            <span class="group inline-block mr-4">
              <div class="w-10 h-10 lg:h-16 lg:w-16 flex items-center justify-center bg-(--b-heading) rounded-full group-hover:bg-(--b-accent) transition duration-200 text-(--b-background)">
                <div class="text-(--b-background) group-hover:text-(--b-background)/50 transition duration-200">
                  <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewbox="0 0 24 24" fill="none">
                    <path d="M8.5002 12.8L14.2002 18.4C14.6002 18.8 15.2002 18.8 15.6002 18.4C16.0002 18 16.0002 17.4 15.6002 17L10.7002 12L15.6002 7C16.0002 6.6 16.0002 6 15.6002 5.6C15.4002 5.4 15.2002 5.3 14.9002 5.3C14.6002 5.3 14.4002 5.4 14.2002 5.6L8.5002 11.2C8.1002 11.7 8.1002 12.3 8.5002 12.8C8.5002 12.7 8.5002 12.7 8.5002 12.8Z" fill="currentColor"></path>
                  </svg>
                </div>
              </div>
            </span>
            <span class="group inline-block">
              <div class="w-10 h-10 lg:h-16 lg:w-16 flex items-center justify-center bg-(--b-heading) rounded-full group-hover:bg-(--b-accent) transition duration-200 text-(--b-background)">
                <div class="text-(--b-background) group-hover:text-(--b-background)/50 transition duration-200">
                  <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewbox="0 0 24 24" fill="none">
                    <path d="M15.5397 11.29L9.87974 5.64C9.78677 5.54627 9.67617 5.47188 9.55431 5.42111C9.43246 5.37034 9.30175 5.3442 9.16974 5.3442C9.03773 5.3442 8.90702 5.37034 8.78516 5.42111C8.6633 5.47188 8.5527 5.54627 8.45974 5.64C8.27349 5.82736 8.16895 6.08081 8.16895 6.345C8.16895 6.60918 8.27349 6.86264 8.45974 7.05L13.4097 12.05L8.45974 17C8.27349 17.1874 8.16895 17.4408 8.16895 17.705C8.16895 17.9692 8.27349 18.2226 8.45974 18.41C8.55235 18.5045 8.6628 18.5797 8.78467 18.6312C8.90655 18.6826 9.03743 18.7094 9.16974 18.71C9.30204 18.7094 9.43293 18.6826 9.5548 18.6312C9.67668 18.5797 9.78712 18.5045 9.87974 18.41L15.5397 12.76C15.6412 12.6664 15.7223 12.5527 15.7777 12.4262C15.8331 12.2997 15.8617 12.1631 15.8617 12.025C15.8617 11.8869 15.8331 11.7503 15.7777 11.6238C15.7223 11.4973 15.6412 11.3836 15.5397 11.29Z" fill="currentColor"></path>
                  </svg>
                </div>
              </div>
            </span>
          </div>
          <span class="group hidden sm:inline-block">
            <div class="w-10 h-10 lg:h-16 lg:w-16 flex items-center justify-center bg-(--b-heading) rounded-full group-hover:bg-(--b-accent) transition duration-200 text-(--b-background)">
              <div class="text-(--b-background) group-hover:text-(--b-background)/50 transition duration-200">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewbox="0 0 24 24" fill="none">
                  <path d="M15.5397 11.29L9.87974 5.64C9.78677 5.54627 9.67617 5.47188 9.55431 5.42111C9.43246 5.37034 9.30175 5.3442 9.16974 5.3442C9.03773 5.3442 8.90702 5.37034 8.78516 5.42111C8.6633 5.47188 8.5527 5.54627 8.45974 5.64C8.27349 5.82736 8.16895 6.08081 8.16895 6.345C8.16895 6.60918 8.27349 6.86264 8.45974 7.05L13.4097 12.05L8.45974 17C8.27349 17.1874 8.16895 17.4408 8.16895 17.705C8.16895 17.9692 8.27349 18.2226 8.45974 18.41C8.55235 18.5045 8.6628 18.5797 8.78467 18.6312C8.90655 18.6826 9.03743 18.7094 9.16974 18.71C9.30204 18.7094 9.43293 18.6826 9.5548 18.6312C9.67668 18.5797 9.78712 18.5045 9.87974 18.41L15.5397 12.76C15.6412 12.6664 15.7223 12.5527 15.7777 12.4262C15.8331 12.2997 15.8617 12.1631 15.8617 12.025C15.8617 11.8869 15.8331 11.7503 15.7777 11.6238C15.7223 11.4973 15.6412 11.3836 15.5397 11.29Z" fill="currentColor"></path>
                </svg>
              </div>
            </div>
          </span>
        </div>
      </div>
    </div>
  </div>
</div>
