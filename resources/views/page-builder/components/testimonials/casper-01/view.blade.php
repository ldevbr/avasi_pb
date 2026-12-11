<div class="relative overflow-hidden overflow-x-clip">
  <div class="relative container mx-auto px-4">
    <div class="flex flex-wrap items-center -mx-4">
      <div class="w-full xl:w-2/5 px-4 mb-20 xl:mb-0">
        <div class="relative max-w-xl xl:max-w-md mx-auto xl:mx-0 md:pb-52">
          @if ($elements['images'] && filled($data['images']))
          @foreach ($data['images'] as $item)
          @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'mb-16 w-full', 'placeholderClass' => 'mb-16 w-full aspect-[4/3]'])
          @endforeach
          @endif
          <div class="relative z-10">
            <h2 class="font-heading text-4xl sm:text-5xl sm:text-6xl lg:text-7xl font-medium text-(--b-heading) tracking-tight mb-8">{{ $data['title'] }}</h2>
            @if ($elements['subtitle'] && filled($data['subtitle']))
            <p class="text-xl text-(--b-text) leading-relaxed mb-8">{{ $data['subtitle'] }}</p>
            @endif
            <x-pb::button :pb="$pb" :button="$data['button']" class="pb-btn-secondary group inline-flex h-14 px-7 items-center justify-center text-base font-medium bg-transparent border-2"><x-slot:after><span><svg width="24" height="24" viewbox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M17.9199 6.62C17.8185 6.37565 17.6243 6.18147 17.3799 6.08C17.2597 6.02876 17.1306 6.00158 16.9999 6H6.99994C6.73472 6 6.48037 6.10536 6.29283 6.29289C6.1053 6.48043 5.99994 6.73478 5.99994 7C5.99994 7.26522 6.1053 7.51957 6.29283 7.70711C6.48037 7.89464 6.73472 8 6.99994 8H14.5899L6.28994 16.29C6.19621 16.383 6.12182 16.4936 6.07105 16.6154C6.02028 16.7373 5.99414 16.868 5.99414 17C5.99414 17.132 6.02028 17.2627 6.07105 17.3846C6.12182 17.5064 6.19621 17.617 6.28994 17.71C6.3829 17.8037 6.4935 17.8781 6.61536 17.9289C6.73722 17.9797 6.86793 18.0058 6.99994 18.0058C7.13195 18.0058 7.26266 17.9797 7.38452 17.9289C7.50638 17.8781 7.61698 17.8037 7.70994 17.71L15.9999 9.41V17C15.9999 17.2652 16.1053 17.5196 16.2928 17.7071C16.4804 17.8946 16.7347 18 16.9999 18C17.2652 18 17.5195 17.8946 17.707 17.7071C17.8946 17.5196 17.9999 17.2652 17.9999 17V7C17.9984 6.86932 17.9712 6.74022 17.9199 6.62Z" fill="currentColor"></path></svg></span></x-slot:after></x-pb::button>
          </div>
          </div>
      </div>
      <div class="relative w-full xl:w-3/5 px-4">
        <div class="relative max-w-2xl mx-auto xl:mr-0">
          @foreach ($data['testimonials'] as $item)
          <div class="md:max-w-xl pl-8 pr-14 py-6 mb-8 md:h-40 rounded-3xl shadow-box-violet overflow-hidden bg-(--b-heading)/10">
            <div class="flex items-start">
              @include('page-builder.partials.image', ['image' => $item['avatar'], 'class' => 'shrink-0 block w-14 h-14 rounded-full', 'placeholderClass' => 'shrink-0 block w-14 h-14 rounded-full size-10'])
              <div class="ml-5">
                <div class="md:flex mb-3 items-center justify-between">
                  <div>
                    <span class="block text-xl text-(--b-background)/50 font-medium mb-1">{{ $item['name'] }}</span>
                    <span class="block text-sm text-(--b-background)">{{ $item['role'] }}</span>
                  </div>
                  <div class="flex items-center">
                    <svg width="20" height="20" viewbox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path fill-rule="evenodd" clip-rule="evenodd" d="M11.227 0.796478L13.2574 5.09148C13.4564 5.51312 13.8405 5.8055 14.2859 5.87316L18.8282 6.56543C19.9504 6.73699 20.397 8.17711 19.5848 9.00228L16.3002 12.344C15.9774 12.6727 15.8305 13.1451 15.9068 13.609L16.682 18.3268C16.8729 19.4939 15.6997 20.3843 14.6967 19.8322L10.6369 17.6032C10.2389 17.3845 9.76225 17.3845 9.3631 17.6032L5.30334 19.8322C4.30026 20.3843 3.1271 19.4939 3.31916 18.3268L4.09316 13.609C4.16952 13.1451 4.02259 12.6727 3.6998 12.344L0.4152 9.00228C-0.396983 8.17711 0.0496019 6.73699 1.17185 6.56543L5.71406 5.87316C6.15949 5.8055 6.54475 5.51312 6.74375 5.09148L8.77305 0.796478C9.27517 -0.265493 10.7248 -0.265493 11.227 0.796478Z" fill="currentColor"></path>
                    </svg>
                    <span class="ml-2.5 text-xl font-medium text-(--b-background)/50">{{ $item['text'] }}</span>
                  </div>
                </div>
                <p class="text-lg text-(--b-background)/50">{{ $item['quote'] }}</p>
              </div>
            </div>
          </div>
          @endforeach
          <div class="visibility-item mt-8">
            <div class="md:max-w-xl md:ml-20 pl-8 pr-14 py-6 md:h-40 rounded-3xl shadow-box-violet overflow-hidden bg-(--b-heading)/10">
              <div class="flex items-start">
                @if ($elements['image'])
                @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'shrink-0 block w-14 h-14 rounded-full', 'placeholderClass' => 'shrink-0 block w-14 h-14 rounded-full'])
                @endif
                <div class="ml-5">
                  <div class="md:flex mb-3 items-center justify-between">
                    <div>
                      @if ($elements['note'] && filled($data['note']))
                      <span class="block text-xl text-(--b-background)/50 font-medium mb-1">{{ $data['note'] }}</span>
                      @endif
                      @if ($elements['extra_text'] && filled($data['extra_text']))
                      <span class="block text-sm text-(--b-background)">{{ $data['extra_text'] }}</span>
                      @endif
                    </div>
                    <div class="flex items-center">
                      <svg width="20" height="20" viewbox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M11.227 0.796478L13.2574 5.09148C13.4564 5.51312 13.8405 5.8055 14.2859 5.87316L18.8282 6.56543C19.9504 6.73699 20.397 8.17711 19.5848 9.00228L16.3002 12.344C15.9774 12.6727 15.8305 13.1451 15.9068 13.609L16.682 18.3268C16.8729 19.4939 15.6997 20.3843 14.6967 19.8322L10.6369 17.6032C10.2389 17.3845 9.76225 17.3845 9.3631 17.6032L5.30334 19.8322C4.30026 20.3843 3.1271 19.4939 3.31916 18.3268L4.09316 13.609C4.16952 13.1451 4.02259 12.6727 3.6998 12.344L0.4152 9.00228C-0.396983 8.17711 0.0496019 6.73699 1.17185 6.56543L5.71406 5.87316C6.15949 5.8055 6.54475 5.51312 6.74375 5.09148L8.77305 0.796478C9.27517 -0.265493 10.7248 -0.265493 11.227 0.796478Z" fill="currentColor"></path>
                      </svg>
                      @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
                      <span class="ml-2.5 text-xl font-medium text-(--b-background)/50">{{ $data['extra_text_2'] }}</span>
                      @endif
                    </div>
                  </div>
                  @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
                  <p class="text-lg text-(--b-background)/50">{{ $data['extra_text_3'] }}</p>
                  @endif
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
