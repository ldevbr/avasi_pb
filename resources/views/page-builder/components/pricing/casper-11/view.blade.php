<div class="relative overflow-hidden overflow-x-clip">
  <div class="relative container mx-auto px-4">
    @if ($elements['image'])
    @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'hidden md:block absolute bottom-0 right-0 -mr-8 xl:-mr-0 w-52 lg:w-auto', 'placeholderClass' => 'hidden md:block absolute bottom-0 right-0 -mr-8 xl:-mr-0 w-52 lg:w-auto aspect-[4/3]'])
    @endif
    <div class="relative max-w-2xl mx-auto mb-16 text-center">
      @if ($elements['image_2'])
      @include('page-builder.partials.image', ['image' => $data['image_2'], 'class' => 'hidden md:block absolute bottom-0 left-0 -ml-20 lg:-ml-40 xl:-ml-80 w-40 lg:w-auto', 'placeholderClass' => 'hidden md:block absolute bottom-0 left-0 -ml-20 lg:-ml-40 xl:-ml-80 w-40 lg:w-auto aspect-[4/3]'])
      @endif
      @if ($elements['badge'] && filled($data['badge']))
      <span class="inline-flex items-center px-3.5 h-7 mb-4 text-xs font-medium text-(--b-heading) leading-6 bg-gradient-tag rounded-full">{{ $data['badge'] }}</span>
      @endif
      <h2 class="font-heading text-4xl sm:text-5xl sm:text-6xl xl:text-7xl font-medium text-(--b-heading) tracking-tight mb-4">{{ $data['title'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="max-w-md mx-auto text-lg text-(--b-text) tracking-tight mb-5">{{ $data['subtitle'] }}</p>
      @endif
      <div class="inline-flex items-center justify-center p-1.5 bg-(--b-heading)/10 rounded-full">
        @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'inline-block h-12 px-6 text-base font-medium tracking-tight text-(--b-heading) rounded-full transition duration-200'])
        @if ($elements['secondary_button'])
        @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'inline-block h-12 px-6 text-base font-medium tracking-tight text-(--b-heading) rounded-full transition duration-200'])
        @endif
      </div>
    </div>
    <div class="max-w-sm lg:max-w-4xl mx-auto">
      <div class="flex flex-wrap -mx-4">
        @foreach ($data['plans'] as $item)
        <div class="w-full lg:w-1/2 px-4 mb-8 lg:mb-0">
          <div class="relative p-10 rounded-3xl overflow-hidden">
            <div class="relative max-w-xs pr-4">
              @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'block mb-8 w-full', 'placeholderClass' => 'block mb-8 w-full aspect-[4/3]'])
              <h3 class="text-5xl font-semibold text-(--b-heading) mb-6">{{ $item['price'] }}</h3>
              <span class="block text-2xl font-medium text-(--b-heading) mb-1">{{ $item['name'] }}</span>
              <p class="text-sm text-(--b-text) leading-snug mb-8">{{ $item['text'] }}</p>
              <x-pb::button :pb="$pb" :button="$item['button']" class="pb-btn group inline-flex w-full md:w-auto h-14 px-7 items-center justify-center text-base font-medium"><x-slot:after><svg width="24" height="24" viewbox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M17.9199 6.62C17.8185 6.37565 17.6243 6.18147 17.3799 6.08C17.2597 6.02876 17.1306 6.00158 16.9999 6H6.99994C6.73472 6 6.48037 6.10536 6.29283 6.29289C6.1053 6.48043 5.99994 6.73478 5.99994 7C5.99994 7.26522 6.1053 7.51957 6.29283 7.70711C6.48037 7.89464 6.73472 8 6.99994 8H14.5899L6.28994 16.29C6.19621 16.383 6.12182 16.4936 6.07105 16.6154C6.02028 16.7373 5.99414 16.868 5.99414 17C5.99414 17.132 6.02028 17.2627 6.07105 17.3846C6.12182 17.5064 6.19621 17.617 6.28994 17.71C6.3829 17.8037 6.4935 17.8781 6.61536 17.9289C6.73722 17.9797 6.86793 18.0058 6.99994 18.0058C7.13195 18.0058 7.26266 17.9797 7.38452 17.9289C7.50638 17.8781 7.61698 17.8037 7.70994 17.71L15.9999 9.41V17C15.9999 17.2652 16.1053 17.5196 16.2928 17.7071C16.4804 17.8946 16.7347 18 16.9999 18C17.2652 18 17.5195 17.8946 17.707 17.7071C17.8946 17.5196 17.9999 17.2652 17.9999 17V7C17.9984 6.86932 17.9712 6.74022 17.9199 6.62Z" fill="currentColor"></path></svg></x-slot:after></x-pb::button>
            </div>
          </div>
          <div class="visibility-item relative p-10 rounded-3xl overflow-hidden">
            <div class="relative max-w-xs pr-4">
              @include('page-builder.partials.image', ['image' => $item['image_2'], 'class' => 'block mb-8 w-full', 'placeholderClass' => 'block mb-8 w-full aspect-[4/3]'])
              <h3 class="text-5xl font-semibold text-(--b-heading) mb-6">{{ $item['extra_text'] }}</h3>
              <span class="block text-2xl font-medium text-(--b-heading) mb-1">{{ $item['extra_text_2'] }}</span>
              <p class="text-sm text-(--b-text) leading-snug mb-8">{{ $item['extra_text_3'] }}</p>
              <x-pb::button :pb="$pb" :button="$item['button_2']" class="pb-btn group inline-flex w-full md:w-auto h-14 px-7 items-center justify-center text-base font-medium"><x-slot:after><svg width="24" height="24" viewbox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M17.9199 6.62C17.8185 6.37565 17.6243 6.18147 17.3799 6.08C17.2597 6.02876 17.1306 6.00158 16.9999 6H6.99994C6.73472 6 6.48037 6.10536 6.29283 6.29289C6.1053 6.48043 5.99994 6.73478 5.99994 7C5.99994 7.26522 6.1053 7.51957 6.29283 7.70711C6.48037 7.89464 6.73472 8 6.99994 8H14.5899L6.28994 16.29C6.19621 16.383 6.12182 16.4936 6.07105 16.6154C6.02028 16.7373 5.99414 16.868 5.99414 17C5.99414 17.132 6.02028 17.2627 6.07105 17.3846C6.12182 17.5064 6.19621 17.617 6.28994 17.71C6.3829 17.8037 6.4935 17.8781 6.61536 17.9289C6.73722 17.9797 6.86793 18.0058 6.99994 18.0058C7.13195 18.0058 7.26266 17.9797 7.38452 17.9289C7.50638 17.8781 7.61698 17.8037 7.70994 17.71L15.9999 9.41V17C15.9999 17.2652 16.1053 17.5196 16.2928 17.7071C16.4804 17.8946 16.7347 18 16.9999 18C17.2652 18 17.5195 17.8946 17.707 17.7071C17.8946 17.5196 17.9999 17.2652 17.9999 17V7C17.9984 6.86932 17.9712 6.74022 17.9199 6.62Z" fill="currentColor"></path></svg></x-slot:after></x-pb::button>
            </div>
          </div>
        </div>
        @endforeach
        </div>
    </div>
  </div>
</div>
