<div class="overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="max-w-md mx-auto lg:max-w-none">
      <div class="flex flex-wrap -mx-4 items-center">
        <div class="w-full lg:w-1/2 mb-8 lg:mb-0 px-4">
          <div class="lg:max-w-md mx-auto">
            <h4 class="text-4xl text-(--b-heading) font-bold mb-5">{{ $data['title'] }}</h4>
            @if ($elements['subtitle'] && filled($data['subtitle']))
            <p class="text-(--b-text) mb-10">{{ $data['subtitle'] }}</p>
            @endif
            <div class="flex flex-col sm:flex-row flex-wrap sm:items-center">
              @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'relative group inline-block h-12 w-full sm:w-auto mb-3 sm:mb-0 sm:mr-4 px-8 py-3 text-center font-bold text-(--b-background) transition duration-200 overflow-hidden'])
              @if ($elements['note'] && filled($data['note']))
              <span class="relative group inline-flex items-center justify-center p-px overflow-hidden">
                <div class="relative text-center bg-(--b-background) w-full h-full px-6 py-3">
                  <span class="font-bold text-transparent bg-clip-text bg-linear-to-r from-(--b-accent) via-(--b-accent) to-(--b-accent)">{{ $data['note'] }}</span>
                </div>
              </span>
              @endif
            </div>
          </div>
        </div>
        @if ($elements['items'] && filled($data['items']))
        <div class="w-full lg:w-1/2 px-4">
          <div class="flex flex-wrap -mx-4">
            @foreach ($data['items'] as $item)
            <div class="w-full lg:w-1/2 mb-6 lg:mb-0 px-4">
              <div class="h-full p-8 border border-(--b-text)/20">
                <div class="mb-10">
                  <svg width="37" height="29" viewbox="0 0 37 29" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M1.625 20.125C1.625 24.2671 4.98286 27.625 9.125 27.625H26C31.1777 27.625 35.375 23.4277 35.375 18.25C35.375 13.0723 31.1777 8.875 26 8.875C25.9375 8.875 25.8751 8.87562 25.8128 8.87683C24.9449 4.59672 21.1612 1.375 16.625 1.375C11.4473 1.375 7.25 5.57233 7.25 10.75C7.25 11.4566 7.32817 12.1449 7.47633 12.8068C4.12731 13.558 1.625 16.5493 1.625 20.125Z" stroke="url(#paint0_linear_2705_115)" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"></path>
                    <defs><lineargradient x1="1.625" y1="1.375" x2="38.7904" y2="21.2329" gradientunits="userSpaceOnUse"><stop stop-color="#FBFF25"><stop offset="0.21875" stop-color="#E7E542"><stop offset="0.453125" stop-color="#AAEA5E"><stop offset="0.697917" stop-color="#51D9C6"><stop offset="1" stop-color="#4AA8FF"></stop></stop></stop></stop></stop></lineargradient></defs>
                  </svg>
                </div>
                <h5 class="text-xl font-bold text-(--b-heading) mb-3">{{ $item['title'] }}</h5>
                <p class="text-(--b-text)">{{ $item['text'] }}</p>
              </div>
            </div>
            @endforeach
            </div>
        </div>
        @endif
      </div>
    </div>
  </div>
</div>
