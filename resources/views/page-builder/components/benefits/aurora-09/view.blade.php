<div class="relative overflow-x-clip">
  <div class="relative z-10 container px-4 mx-auto">
    <div class="flex flex-wrap -mx-4">
      @if ($elements['image'])
      <div class="w-full md:w-1/2 lg:w-7/12 px-4 order-last md:order-first">
        <div>
          @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'block w-full', 'placeholderClass' => 'block w-full aspect-[4/3]'])
        </div>
      </div>
      @endif
      <div class="w-full md:w-1/2 lg:w-5/12 px-4 mb-16 md:mb-0">
        <div class="md:max-w-lg">
          <div class="pb-10 mb-10 border-b border-(--b-accent)">
            <div class="max-w-xs mb-10">
              <h1 class="font-heading tracking-tight text-4xl sm:text-5xl font-bold text-(--b-heading) mb-4">{{ $data['title'] }}</h1>
              @if ($elements['subtitle'] && filled($data['subtitle']))
              <p class="text-(--b-text)">{{ $data['subtitle'] }}</p>
              @endif
            </div>
            <x-pb::button :pb="$pb" :button="$data['button']" class="pb-btn-secondary sm:shrink-0 group relative w-full sm:w-auto h-12 flex sm:inline-flex items-center justify-center px-5 font-bold border shadow-md"><x-slot:after><span class="transform group-hover:translate-x-1 transition duration-300"><svg width="20" height="20" viewbox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7.5 5L12.5 10L7.5 15" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path></svg></span></x-slot:after></x-pb::button>
          </div>
          <div class="max-w-md mb-10">
            <span class="block mb-5">
              <svg width="13" height="9" viewbox="0 0 13 9" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M6.18 0.939999L4.32 8.02H0.24L3.18 0.939999H6.18ZM12.06 0.939999L10.2 8.02H6.12L9.03 0.939999H12.06Z" fill="white"></path>
              </svg>
            </span>
            @if ($elements['note'] && filled($data['note']))
            <p class="font-medium text-(--b-heading)">{{ $data['note'] }}</p>
            @endif
          </div>
          <div class="sm:flex items-center justify-between">
            <div class="flex items-center mb-6 sm:mb-0">
              @if ($elements['image_2'])
              @include('page-builder.partials.image', ['image' => $data['image_2'], 'class' => 'block w-10 h-10 rounded-full', 'placeholderClass' => 'block w-10 h-10 rounded-full'])
              @endif
              <div class="ml-4">
                @if ($elements['extra_text'] && filled($data['extra_text']))
                <span class="block text-sm font-semibold text-(--b-heading) mb-1">{{ $data['extra_text'] }}</span>
                @endif
                @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
                <span class="block text-xs text-(--b-heading)">{{ $data['extra_text_2'] }}</span>
                @endif
              </div>
            </div>
            @if ($elements['image_3'])
            <div>
              @include('page-builder.partials.image', ['image' => $data['image_3'], 'class' => 'block w-full', 'placeholderClass' => 'block w-full aspect-[4/3]'])
            </div>
            @endif
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
