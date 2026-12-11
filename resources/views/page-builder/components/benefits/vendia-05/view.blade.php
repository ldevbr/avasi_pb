<div class="overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="flex flex-wrap -mx-4">
      <div class="w-full lg:w-1/3 px-4 mb-8 lg:mb-0">
        <div class="inline-flex items-center">
          <div class="shrink-0 inline-flex w-16 h-16 mr-5 items-center justify-center rounded-full border border-(--b-text)/20">
            <svg width="32" height="32" viewbox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M17.3333 9.33337H28M28 9.33337V20M28 9.33337L17.3333 20L12 14.6667L4 22.6667" stroke="url(#paint0_linear_2278_1052)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
              <defs><lineargradient x1="4" y1="9.33337" x2="25.7842" y2="25.6288" gradientunits="userSpaceOnUse"><stop stop-color="#FBFF25"><stop offset="0.21875" stop-color="#E7E542"><stop offset="0.453125" stop-color="#AAEA5E"><stop offset="0.697917" stop-color="#51D9C6"><stop offset="1" stop-color="#4AA8FF"></stop></stop></stop></stop></stop></lineargradient></defs>
            </svg>
          </div>
          <div>
            <h4 class="font-bold text-(--b-heading)">{{ $data['title'] }}</h4>
            @if ($elements['subtitle'] && filled($data['subtitle']))
            <span class="text-(--b-text) font-medium">{{ $data['subtitle'] }}</span>
            @endif
          </div>
        </div>
      </div>
      <div class="w-full lg:w-1/3 px-4 mb-8 lg:mb-0">
        <div class="inline-flex items-center">
          <div class="shrink-0 inline-flex w-16 h-16 mr-5 items-center justify-center rounded-full border border-(--b-text)/20">
            <svg width="32" height="32" viewbox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M25.904 20.571C25.5317 20.1987 25.0576 19.9449 24.5413 19.8417L21.358 19.205C19.6135 18.8561 17.8025 19.0986 16.2113 19.8942L15.7881 20.1058C14.197 20.9014 12.386 21.144 10.6415 20.7951L8.06584 20.2799C7.19155 20.1051 6.28771 20.3787 5.65725 21.0092M10.6664 5.33337H21.3331L19.9997 6.66671V13.5621C19.9997 14.2694 20.2807 14.9477 20.7808 15.4478L27.4475 22.1144C29.1274 23.7943 27.9376 26.6667 25.5618 26.6667H6.43764C4.06189 26.6667 2.87211 23.7943 4.55202 22.1144L11.2187 15.4478C11.7188 14.9477 11.9997 14.2694 11.9997 13.5621V6.66671L10.6664 5.33337Z" stroke="url(#paint0_linear_2278_1063)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
              <defs><lineargradient x1="3.76562" y1="5.33337" x2="31.99" y2="18.7863" gradientunits="userSpaceOnUse"><stop stop-color="#FBFF25"><stop offset="0.21875" stop-color="#E7E542"><stop offset="0.453125" stop-color="#AAEA5E"><stop offset="0.697917" stop-color="#51D9C6"><stop offset="1" stop-color="#4AA8FF"></stop></stop></stop></stop></stop></lineargradient></defs>
            </svg>
          </div>
          <div>
            @if ($elements['extra_text'] && filled($data['extra_text']))
            <h4 class="font-bold text-(--b-heading)">{{ $data['extra_text'] }}</h4>
            @endif
            @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
            <span class="text-(--b-text) font-medium">{{ $data['extra_text_2'] }}</span>
            @endif
          </div>
        </div>
      </div>
      <div class="w-full lg:w-1/3 px-4">
        <div class="inline-flex items-center">
          <div class="shrink-0 inline-flex w-16 h-16 mr-5 items-center justify-center rounded-full border border-(--b-text)/20">
            <svg width="32" height="32" viewbox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M4 13.3333H28M9.33333 20H10.6667M16 20H17.3333M8 25.3333H24C26.2091 25.3333 28 23.5424 28 21.3333V10.6666C28 8.45749 26.2091 6.66663 24 6.66663H8C5.79086 6.66663 4 8.45749 4 10.6666V21.3333C4 23.5424 5.79086 25.3333 8 25.3333Z" stroke="url(#paint0_linear_2278_1071)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
              <defs><lineargradient x1="4" y1="6.66663" x2="30.4287" y2="20.7878" gradientunits="userSpaceOnUse"><stop stop-color="#FBFF25"><stop offset="0.21875" stop-color="#E7E542"><stop offset="0.453125" stop-color="#AAEA5E"><stop offset="0.697917" stop-color="#51D9C6"><stop offset="1" stop-color="#4AA8FF"></stop></stop></stop></stop></stop></lineargradient></defs>
            </svg>
          </div>
          <div>
            @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
            <h4 class="font-bold text-(--b-heading)">{{ $data['extra_text_3'] }}</h4>
            @endif
            @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
            <span class="text-(--b-text) font-medium">{{ $data['extra_text_4'] }}</span>
            @endif
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
