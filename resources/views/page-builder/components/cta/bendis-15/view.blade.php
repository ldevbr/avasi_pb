<div class="relative overflow-hidden overflow-x-clip">
  @if ($elements['background'] && ($backgroundUrl = $pb->image($data['background'])))
  <img src="{{ $backgroundUrl }}" alt="" class="absolute top-0 left-0 w-full h-full object-cover" aria-hidden="true">
  <div class="absolute inset-0 bg-(--b-background)/70" aria-hidden="true"></div>
  @endif
  <div class="relative container px-4 mx-auto z-10">
    <div class="max-w-xl mx-auto lg:mx-0 py-12 pl-16 pr-32 bg-(--b-background) clip-path-right-top">
      <h3 class="mb-4 text-2xl font-semibold text-(--b-accent)">{{ $data['title'] }}</h3>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="mb-7 text-(--b-text) text-base leading-relaxed">{{ $data['subtitle'] }}</p>
      @endif
      <x-pb::button :pb="$pb" :button="$data['button']" class="flex items-center text-(--b-accent) text-sm font-bold uppercase hover:underline"><x-slot:after><span class="ml-2"><svg width="8" height="12" viewbox="0 0 8 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1.875 0L0 1.875L4.125 6L0 10.125L1.875 12L7.875 6L1.875 0Z" fill="currentColor"></path></svg></span></x-slot:after></x-pb::button>
    </div>
  </div>
</div>
