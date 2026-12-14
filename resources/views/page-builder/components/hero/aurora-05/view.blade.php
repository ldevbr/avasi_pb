<div class="relative overflow-x-clip">
  <div class="relative">
    <div class="pb-container">
      <div class="max-w-2xl mb-14 mx-auto text-center">
        <div class="group relative inline-flex mb-6 items-center rounded-full shadow-md overflow-hidden">
          <div class="flex flex-wrap sm:flex-nowrap items-center px-6 sm:px-4 py-4 sm:py-2 bg-(--b-background) group-hover:bg-(--b-accent)/10 transition duration-300 rounded-full">
            @if ($elements['extra_text'] && filled($data['extra_text']))
            <span class="text-sm">{{ $data['extra_text'] }}</span>
            @endif
            <div class="mt-1 sm:mt-0 mx-auto sm:mr-0 sm:ml-2 flex items-center">
              @if ($elements['badge'] && filled($data['badge']))
              <span class="pb-eyebrow mr-3 inline-block text-transparent bg-clip-text bg-linear-to-b from-(--b-accent) via-(--b-accent) to-(--b-accent) group-hover:from-(--b-accent) group-hover:via-(--b-accent) group-hover:to-(--b-accent)">{{ $data['badge'] }}</span>
              @endif
              <span class="group-hover:hidden">
                <svg width="11" height="10" viewbox="0 0 11 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M1.00004 5H9.33337M9.33337 5L5.33337 1M9.33337 5L5.33337 9" stroke="url(#paint0_linear_3112_14890)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                  <defs><lineargradient x1="9.46358" y1="-1.5" x2="5.46163" y2="9.11123" gradientunits="userSpaceOnUse"><stop stop-color="#ACE348"><stop offset="1" stop-color="#25ACA0"></stop></stop></lineargradient></defs>
                </svg>
              </span>
              <span class="hidden group-hover:block">
                <svg width="11" height="10" viewbox="0 0 11 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M1.00004 5H9.33337M9.33337 5L5.33337 1M9.33337 5L5.33337 9" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
              </span>
            </div>
          </div>
        </div>
        <div class="max-w-lg sm:max-w-xl lg:max-w-none mx-auto">
          <h1 class="pb-display mb-6 text-(--b-heading)">{{ $data['title'] }}</h1>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="pb-lead max-w-lg mx-auto text-(--b-text) mb-10">{{ $data['subtitle'] }}</p>
          @endif
          <x-pb::button :pb="$pb" :button="$data['button']" class="pb-btn group relative sm:inline-flex"><x-slot:after><span class="transform group-hover:translate-x-1 transition duration-100"><svg width="7" height="12" viewbox="0 0 7 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1 1L6 6L1 11" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path></svg></span></x-slot:after></x-pb::button>
        </div>
      </div>
      @if ($elements['image'])
      @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'block mx-auto w-full aspect-[4/3] max-h-[40rem]'])
      @endif
    </div>
  </div>
</div>
