<div class="relative overflow-x-clip">
  @if ($elements['images'] && filled($data['images']))
  @foreach ($data['images'] as $item)
  @include('page-builder.partials.image', ['image' => $item['image'], 'role' => 'photo', 'frame' => 'hidden xl:block absolute bottom-0 left-1/2 h-full transform -translate-x-1/2 ml-20 2xl:ml-0 z-10 w-full'])
  @endforeach
  @endif
  <div class="pb-container relative">
    <div class="flex flex-wrap items-end">
      <div class="w-full lg:w-auto">
        <div class="max-w-md xl:max-w-xl pt-12 md:pt-24 xl:pt-48 lg:pb-52 mb-20 lg:mb-0 mx-auto xl:mx-0">
          <div class="relative mb-14">
            <h1 class="pb-display mb-12 text-(--b-heading)">{{ $data['title'] }}</h1>
@if ($elements['items'] && filled($data['items']))
<div class="relative">
              @foreach ($data['items'] as $item)
              <h1 class="block text-(--b-heading)">{{ $item['text'] }}</h1>
              @endforeach
              </div>
@endif
          </div>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <div class="max-w-sm 2xl:ml-14">
            <p class="pb-lead text-(--b-heading)">{{ $data['subtitle'] }}</p>
          </div>
          @endif
        </div>
      </div>
      <div class="lg:hidden w-full">
        <div class="max-w-md mx-auto xl:mr-0 py-8 px-8 bg-(--b-heading) text-(--b-background)">
          @if ($elements['extra_text'] && filled($data['extra_text']))
          <p class="text-(--b-background) mb-7">{{ $data['extra_text'] }}</p>
          @endif
          <x-pb::button :pb="$pb" :button="$data['button']" class="pb-btn text-transparent bg-clip-text"><x-slot:after><span class="animate-bounce"><svg width="11" height="10" viewbox="0 0 11 10" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M2.95669 0.757299L9.55635 0.757299M9.55635 0.757299L9.55635 7.35696M9.55635 0.757299L1.07107 9.24258" stroke="url(#paint0_linear_2717_1011)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path><defs><lineargradient x1="-2.22876" y1="5.94275" x2="12.1078" y2="1.59138" gradientunits="userSpaceOnUse"><stop stop-color="#FBFF25"><stop offset="0.21875" stop-color="#E7E542"><stop offset="0.453125" stop-color="#AAEA5E"><stop offset="0.697917" stop-color="#51D9C6"><stop offset="1" stop-color="#4AA8FF"></stop></stop></stop></stop></stop></lineargradient></defs></svg></span></x-slot:after></x-pb::button>
        </div>
      </div>
    </div>
    <div class="hidden lg:block absolute bottom-0 right-0 max-w-md mx-auto xl:mr-0 py-8 px-12 bg-(--b-heading) text-(--b-background)">
      @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
      <p class="text-(--b-background) mb-7">{{ $data['extra_text_2'] }}</p>
      @endif
      @if ($elements['secondary_button'])
      <x-pb::button :pb="$pb" :button="$data['secondary_button']" class="pb-btn text-transparent bg-clip-text"><x-slot:after><span class="animate-bounce"><svg width="11" height="10" viewbox="0 0 11 10" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M2.95669 0.757299L9.55635 0.757299M9.55635 0.757299L9.55635 7.35696M9.55635 0.757299L1.07107 9.24258" stroke="url(#paint0_linear_2717_1018)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path><defs><lineargradient x1="-2.22876" y1="5.94275" x2="12.1078" y2="1.59138" gradientunits="userSpaceOnUse"><stop stop-color="#FBFF25"><stop offset="0.21875" stop-color="#E7E542"><stop offset="0.453125" stop-color="#AAEA5E"><stop offset="0.697917" stop-color="#51D9C6"><stop offset="1" stop-color="#4AA8FF"></stop></stop></stop></stop></stop></lineargradient></defs></svg></span></x-slot:after></x-pb::button>
      @endif
    </div>
    @if ($elements['image'])
    @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'block lg:hidden w-full max-w-md mx-auto aspect-[4/3] max-h-[40rem]'])
    @endif
  </div>
</div>
