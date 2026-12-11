<div class="overflow-x-clip">
  <div class="container mx-auto px-4 relative">
    <div class="flex flex-wrap -mx-4 justify-center items-center relative">
      <div class="xl:w-1/2 px-4 mb-16 lg:mb-0">
        <div class="relative xl:-ml-40 max-w-md md:max-w-lg lg:max-w-xl mx-auto lg:py-12">
          <h1 class="block font-heading text-6xl sm:text-8xl md:text-9xl font-bold text-(--b-heading)">{{ $data['title'] }}</h1>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <h1 class="sm:pl-6 lg:pl-16 font-heading text-6xl sm:text-8xl md:text-9xl font-bold text-transparent bg-clip-text bg-linear-to-r from-(--b-accent) via-(--b-accent) to-(--b-accent) mb-6 text-(--b-heading)">{{ $data['subtitle'] }}</h1>
          @endif
          @if ($elements['items'] && filled($data['items']))
          <div class="sm:ml-12 xl:ml-40">
            @foreach ($data['items'] as $item)
            <p class="text-2xl font-light text-(--b-heading) mb-6">{{ $item['text'] }}</p>
            @endforeach
            <x-pb::button :pb="$pb" :button="$data['button']" class="pb-btn-secondary group inline-flex items-center text-xl font-bold text-transparent bg-clip-text"><x-slot:after><span class="animate-bounce"><svg width="11" height="10" viewbox="0 0 11 10" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M2.95669 0.757299L9.55635 0.757299M9.55635 0.757299L9.55635 7.35696M9.55635 0.757299L1.07107 9.24258" stroke="url(#paint0_linear_2717_1011)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path><defs><lineargradient x1="-2.22876" y1="5.94275" x2="12.1078" y2="1.59138" gradientunits="userSpaceOnUse"><stop stop-color="#FBFF25"><stop offset="0.21875" stop-color="#E7E542"><stop offset="0.453125" stop-color="#AAEA5E"><stop offset="0.697917" stop-color="#51D9C6"><stop offset="1" stop-color="#4AA8FF"></stop></stop></stop></stop></stop></lineargradient></defs></svg></span></x-slot:after></x-pb::button>
          </div>
          @endif
        </div>
      </div>
      <div class="xl:w-1/2 px-4 xl:order-first">
        <div class="block md:flex max-w-2xl lg:max-w-none mx-auto">
          <div class="flex flex-col justify-center mb-6 md:mb-0 md:mr-8 xl:mr-20">
            @if ($elements['secondary_button'])
            @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn inline-block mb-6 text-sm font-bold text-transparent bg-clip-text'])
            @endif
            @if ($elements['link'])
            @include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'pb-btn-secondary inline-block mb-6 text-sm font-bold text-transparent bg-clip-text'])
            @endif
            @if ($elements['link_2'])
            @include('page-builder.partials.button', ['button' => $data['link_2'], 'class' => 'pb-btn-secondary inline-block text-sm font-bold text-transparent bg-clip-text'])
            @endif
          </div>
          @if ($elements['image'])
          <div>
            @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'block mx-auto w-full', 'placeholderClass' => 'block mx-auto w-full aspect-[4/3]'])
          </div>
          @endif
        </div>
      </div>
    </div>
  </div>
</div>
