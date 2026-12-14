<div class="relative overflow-hidden overflow-x-clip">
  @if ($elements['background'] && ($backgroundUrl = $pb->image($data['background'])))
  <img src="{{ $backgroundUrl }}" alt="" class="absolute top-0 left-0 w-full h-full object-cover" aria-hidden="true">
  <div class="absolute inset-0 bg-(--b-background)/70" aria-hidden="true"></div>
  @endif
  <div class="pb-container relative z-10">
    <div class="max-w-xl mx-auto lg:mx-0 py-12 pl-16 pr-32 bg-(--b-background)">
      <h3 class="pb-title mb-4 text-(--b-accent)">{{ $data['title'] }}</h3>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="pb-lead mb-7 text-(--b-text)">{{ $data['subtitle'] }}</p>
      @endif
      <x-pb::button :pb="$pb" :button="$data['button']" class="pb-link flex items-center uppercase"><x-slot:after><span class="ml-2"><svg width="8" height="12" viewbox="0 0 8 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1.875 0L0 1.875L4.125 6L0 10.125L1.875 12L7.875 6L1.875 0Z" fill="currentColor"></path></svg></span></x-slot:after></x-pb::button>
    </div>
  </div>
</div>
