<div class="overflow-x-clip">
  <div class="hidden md:block relative h-16 px-8 bg-(--b-background)">
    <div class="relative flex h-full items-center justify-center">
      @if ($elements['extra_text'] && filled($data['extra_text']))
      <span class="text-sm lg:text-base text-(--b-heading)">{{ $data['extra_text'] }}</span>
      @endif
      <div class="h-6 w-px mx-4 bg-(--b-heading) opacity-20 text-(--b-background)"></div>
      @if ($elements['link'])
      <x-pb::button :pb="$pb" :button="$data['link']" class="inline-flex items-center font-semibold text-(--b-accent) hover:text-(--b-accent)"><x-slot:after><svg width="16" height="16" viewbox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M4.00016 8H12.3335M12.3335 8L8.3335 4M12.3335 8L8.3335 12" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path></svg></x-slot:after></x-pb::button>
      @endif
    </div>
  </div>
  <div class="relative">
    @if ($elements['images'] && filled($data['images']))
    @foreach ($data['images'] as $item)
    @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'hidden lg:block absolute top-0 right-0 w-full max-w-lg xl:max-w-xl', 'placeholderClass' => 'hidden lg:block absolute top-0 right-0 w-full max-w-lg xl:max-w-xl aspect-[4/3]'])
    @endforeach
    @endif
    <div class="container px-4 mx-auto">
      <div class="max-w-sm sm:max-w-lg xl:max-w-2xl mx-auto lg:mx-0 lg:pt-10 lg:pr-10 pb-12 lg:pb-28">
        <h1 class="font-heading tracking-tight text-4xl sm:text-5xl lg:text-6xl font-bold text-(--b-heading) mb-6">{{ $data['title'] }}</h1>
        @if ($elements['note'] && filled($data['note']))
        <p class="max-w-sm xl:max-w-none text-lg text-(--b-heading) mb-10">{{ $data['note'] }}</p>
        @endif
        <div class="flex flex-col sm:flex-row items-center mb-10">
          @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary group relative mb-4 sm:mb-0 sm:mr-8 flex w-full sm:w-auto items-center justify-center h-12 px-4 text-center text-base font-bold'])
          @if ($elements['secondary_button'])
          <x-pb::button :pb="$pb" :button="$data['secondary_button']" class="group inline-flex items-center font-bold text-(--b-heading) hover:text-(--b-accent) transition duration-300"><x-slot:after><span><svg width="20" height="20" viewbox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7.5 5L12.5 10L7.5 15" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path></svg></span></x-slot:after></x-pb::button>
          @endif
        </div>
        <div class="flex flex-col sm:flex-row items-center">
          @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
          <span class="block text-sm text-(--b-text) opacity-50">{{ $data['extra_text_2'] }}</span>
          @endif
          <span class="inline-block my-4 sm:my-0 mx-auto sm:mx-4">
            <svg width="12" height="12" viewbox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
              <g clip-path="url(#clip0_3008_28918)">
                <mask maskunits="userSpaceOnUse" x="0" y="0" width="12" height="12">
                  <path d="M12 0H0V12H12V0Z" fill="white"></path>
                </mask>
                <g mask="url(#mask0_3008_28918)">
                  <path fill-rule="evenodd" clip-rule="evenodd" d="M0 6L4.57763e-07 0H6H12V6C8.6868 6 6.00078 3.3145 6 0.00143555C5.99922 3.3145 3.31322 6 0 6ZM6 12C6 8.68626 8.68632 6 12 6V12H6ZM6 12C6 8.68626 3.31371 6 0 6V12H6Z" fill="currentColor"></path>
                </g>
              </g>
            </svg>
          </span>
          @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
          <span class="block text-sm text-(--b-text) opacity-50">{{ $data['extra_text_3'] }}</span>
          @endif
        </div>
      </div>
    </div>
    </div>
</div>
