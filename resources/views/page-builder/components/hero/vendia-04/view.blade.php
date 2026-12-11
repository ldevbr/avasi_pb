<div class="relative overflow-x-clip">
  @if ($elements['images'] && filled($data['images']))
  @foreach ($data['images'] as $item)
  @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'hidden xl:block absolute bottom-0 left-1/2 h-full transform -translate-x-1/2 ml-20 2xl:ml-0 z-10', 'placeholderClass' => 'hidden xl:block absolute bottom-0 left-1/2 h-full transform -translate-x-1/2 ml-20 2xl:ml-0 z-10 w-full'])
  @endforeach
  @endif
  <div class="container mx-auto px-4 relative">
    <div class="flex flex-wrap items-end">
      <div class="w-full lg:w-auto">
        <div class="max-w-md xl:max-w-xl pt-12 md:pt-24 xl:pt-48 lg:pb-52 mb-20 lg:mb-0 mx-auto xl:mx-0">
          <div class="relative mb-14">
            <div class="relative">
              <h1 class="font-heading block font-bold text-7xl sm:text-9xl md:text-9xl text-(--b-heading)">{{ $data['title'] }}</h1>
              @if ($elements['subtitle'] && filled($data['subtitle']))
              <h1 class="font-heading block font-bold text-7xl sm:text-9xl md:text-9xl sm:-mt-8 md:-mt-14 text-(--b-heading)">{{ $data['subtitle'] }}</h1>
              @endif
              @if ($elements['extra_text'] && filled($data['extra_text']))
              <h1 class="font-heading block font-bold text-7xl sm:text-9xl md:text-9xl sm:-mt-8 md:-mt-14 text-(--b-heading)">{{ $data['extra_text'] }}</h1>
              @endif
            </div>
          </div>
          @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
          <div class="max-w-sm 2xl:ml-14">
            <p class="font-medium text-(--b-heading)">{{ $data['extra_text_2'] }}</p>
          </div>
          @endif
        </div>
      </div>
      <div class="lg:hidden w-full">
        <div class="max-w-md mx-auto xl:mr-0 py-8 px-8 px-sm-12 bg-(--b-background)">
          @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
          <p class="text-base sm:text-2xl font-medium text-(--b-heading) mb-7">{{ $data['extra_text_3'] }}</p>
          @endif
          <x-pb::button :pb="$pb" :button="$data['button']" class="pb-btn inline-flex items-center font-bold text-transparent bg-clip-text"><x-slot:after><span class="animate-bounce"><svg width="11" height="10" viewbox="0 0 11 10" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M2.95669 0.757299L9.55635 0.757299M9.55635 0.757299L9.55635 7.35696M9.55635 0.757299L1.07107 9.24258" stroke="url(#paint0_linear_2717_1011)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path><defs><lineargradient x1="-2.22876" y1="5.94275" x2="12.1078" y2="1.59138" gradientunits="userSpaceOnUse"><stop stop-color="#FBFF25"><stop offset="0.21875" stop-color="#E7E542"><stop offset="0.453125" stop-color="#AAEA5E"><stop offset="0.697917" stop-color="#51D9C6"><stop offset="1" stop-color="#4AA8FF"></stop></stop></stop></stop></stop></lineargradient></defs></svg></span></x-slot:after></x-pb::button>
        </div>
      </div>
    </div>
    <div class="hidden lg:block absolute bottom-0 right-0 max-w-md mx-auto xl:mr-0 py-8 px-12 bg-(--b-background)">
      @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
      <p class="text-xl font-medium text-(--b-heading) mb-7">{{ $data['extra_text_4'] }}</p>
      @endif
      @if ($elements['secondary_button'])
      <x-pb::button :pb="$pb" :button="$data['secondary_button']" class="pb-btn inline-flex items-center font-bold text-transparent bg-clip-text"><x-slot:after><span class="animate-bounce"><svg width="11" height="10" viewbox="0 0 11 10" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M2.95669 0.757299L9.55635 0.757299M9.55635 0.757299L9.55635 7.35696M9.55635 0.757299L1.07107 9.24258" stroke="url(#paint0_linear_2717_1018)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path><defs><lineargradient x1="-2.22876" y1="5.94275" x2="12.1078" y2="1.59138" gradientunits="userSpaceOnUse"><stop stop-color="#FBFF25"><stop offset="0.21875" stop-color="#E7E542"><stop offset="0.453125" stop-color="#AAEA5E"><stop offset="0.697917" stop-color="#51D9C6"><stop offset="1" stop-color="#4AA8FF"></stop></stop></stop></stop></stop></lineargradient></defs></svg></span></x-slot:after></x-pb::button>
      @endif
    </div>
    @if ($elements['image'])
    @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'block lg:hidden w-full max-w-md mx-auto', 'placeholderClass' => 'block lg:hidden w-full max-w-md mx-auto aspect-[4/3]'])
    @endif
  </div>
</div>
