<div class="overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="flex flex-wrap -mx-4">
      <div class="w-full lg:w-1/2 px-4 mb-12 lg:mb-0">
        <div class="max-w-lg mx-auto">
          <div class="inline-flex mb-10 items-center justify-center border border-(--b-text)/20">
            <svg width="40" height="40" viewbox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M26.6665 18.3333V11.6667C26.6665 7.98477 23.6817 5 19.9998 5C16.3179 5 13.3332 7.98477 13.3332 11.6667V18.3333M8.33317 15H31.6665L33.3332 35H6.6665L8.33317 15Z" stroke="url(#paint0_linear_2283_1029)" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"></path>
              <defs><lineargradient x1="6.6665" y1="5" x2="39.8826" y2="17.2701" gradientunits="userSpaceOnUse"><stop stop-color="#FBFF25"><stop offset="0.21875" stop-color="#E7E542"><stop offset="0.453125" stop-color="#AAEA5E"><stop offset="0.697917" stop-color="#51D9C6"><stop offset="1" stop-color="#4AA8FF"></stop></stop></stop></stop></stop></lineargradient></defs>
            </svg>
          </div>
          <h4 class="font-heading font-bold text-2xl text-(--b-heading) mb-4">{{ $data['title'] }}</h4>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="text-(--b-text) mb-10">{{ $data['subtitle'] }}</p>
          @endif
          @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-flex items-center font-bold text-transparent bg-clip-text'])
        </div>
      </div>
      <div class="w-full lg:w-1/2 px-4">
        <div class="max-w-lg mx-auto">
          <div class="inline-flex mb-10 items-center justify-center border border-(--b-text)/20">
            <svg width="40" height="40" viewbox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M5 16.6667H35M11.6667 25H13.3333M20 25H21.6667M10 31.6667H30C32.7614 31.6667 35 29.4281 35 26.6667V13.3333C35 10.5719 32.7614 8.33334 30 8.33334H10C7.23858 8.33334 5 10.5719 5 13.3333V26.6667C5 29.4281 7.23858 31.6667 10 31.6667Z" stroke="url(#paint0_linear_2283_1043)" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"></path>
              <defs><lineargradient x1="5" y1="8.33334" x2="38.0359" y2="25.9848" gradientunits="userSpaceOnUse"><stop stop-color="#FBFF25"><stop offset="0.21875" stop-color="#E7E542"><stop offset="0.453125" stop-color="#AAEA5E"><stop offset="0.697917" stop-color="#51D9C6"><stop offset="1" stop-color="#4AA8FF"></stop></stop></stop></stop></stop></lineargradient></defs>
            </svg>
          </div>
          @if ($elements['note'] && filled($data['note']))
          <h4 class="font-heading font-bold text-2xl text-(--b-heading) mb-4">{{ $data['note'] }}</h4>
          @endif
          @if ($elements['extra_text'] && filled($data['extra_text']))
          <p class="text-(--b-text) mb-10">{{ $data['extra_text'] }}</p>
          @endif
          @if ($elements['secondary_button'])
          @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn inline-flex items-center font-bold text-transparent bg-clip-text'])
          @endif
        </div>
      </div>
    </div>
  </div>
</div>
