<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container relative">
    @if ($elements['image'])
    @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'hidden md:block absolute bottom-0 right-0 md:w-10/12 lg:w-2/3 -mr-52 lg:-mr-16 xl:mr-8 2xl:mr-24 z-10 w-1/2 h-full w-full aspect-[4/3] max-h-[40rem]'])
    @endif
    <div class="relative pt-12 md:pt-24 md:pb-36 xl:pt-36 lg:max-w-3xl">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="pb-eyebrow block mb-4 text-(--b-text)">{{ $data['badge'] }}</span>
      @endif
      <div class="max-w-sm sm:max-w-none">
        <h1 class="pb-title relative mb-14 z-10 text-(--b-heading)">{{ $data['title'] }} <span class="inline-block text-(--b-text) border-b-4 border-(--b-text)/20">{{ $data['title_highlight'] }}</span> {{ $data['title_end'] }}</h1>
      </div>
      <div class="relative z-10 flex flex-col sm:flex-row flex-wrap">
        <x-pb::button :pb="$pb" :button="$data['button']" class="pb-btn group mb-3 sm:mb-0 sm:mr-4"><x-slot:after><span class="group-hover:rotate-45 transform transition duration-75"><svg width="10" height="11" viewbox="0 0 10 11" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M9 1.5L1 9.5" stroke="currentColor" stroke-width="1.3" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path><path d="M9 8.83571V1.5H1.66429" stroke="currentColor" stroke-width="1.3" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path></svg></span></x-slot:after></x-pb::button>
        @if ($elements['secondary_button'])
        <x-pb::button :pb="$pb" :button="$data['secondary_button']" class="pb-btn-secondary group"><x-slot:after><span class="group-hover:rotate-45 transform transition duration-75"><svg width="10" height="11" viewbox="0 0 10 11" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M9 1.5L1 9.5" stroke="currentColor" stroke-width="1.3" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path><path d="M9 8.83571V1.5H1.66429" stroke="currentColor" stroke-width="1.3" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path></svg></span></x-slot:after></x-pb::button>
        @endif
      </div>
      @if ($elements['image_2'])
      @include('page-builder.partials.image', ['image' => $data['image_2'], 'role' => 'photo', 'frame' => 'block mt-6 md:hidden w-full aspect-[4/3] max-h-[40rem]'])
      @endif
    </div>
  </div>
</div>
