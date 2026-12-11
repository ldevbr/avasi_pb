<div class="overflow-x-clip">
  <div class="container px-4 mx-auto mb-24 sm:mb-40">
    <div class="flex items-center mb-12">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="font-heading text-xl text-(--b-heading)">{{ $data['badge'] }}</span>
      @endif
      <div class="mx-4 rounded-full bg-(--b-heading) h-1 w-1 text-(--b-background)"></div>
      @if ($elements['extra_text'] && filled($data['extra_text']))
      <span class="font-heading text-xl text-(--b-heading)">{{ $data['extra_text'] }}</span>
      @endif
    </div>
    <div class="text-center">
      <h1 class="font-heading text-5xl sm:text-6xl lg:text-7xl text-(--b-heading) mb-7">{{ $data['title'] }}</h1>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="text-(--b-text) mb-16">{{ $data['subtitle'] }}</p>
      @endif
      <div class="inline-flex p-2 items-center border border-(--b-text)/20 rounded-full">
        <x-pb::button :pb="$pb" :button="$data['button']" class="pb-btn-secondary inline-flex items-center px-4 py-2 sm:px-8 shadow-sm"><x-slot:before><div><svg width="34" height="34" viewbox="0 0 34 34" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="17" cy="17" r="15.75" fill="none" stroke="currentColor" stroke-width="2.5"></circle><path d="M22.8897 14.1751L21.825 13.1105C21.7901 13.0755 21.7487 13.0477 21.703 13.0287C21.6574 13.0098 21.6084 13 21.559 13C21.5095 13 21.4605 13.0098 21.4149 13.0287C21.3692 13.0477 21.3278 13.0755 21.2929 13.1105L15.8495 18.8567L12.7294 15.7354C12.6579 15.6639 12.5609 15.6238 12.4598 15.6238C12.3586 15.6238 12.2617 15.6639 12.1901 15.7354L11.1115 16.8148C11.04 16.8863 10.9999 16.9833 10.9999 17.0844C10.9999 17.1855 11.04 17.2825 11.1115 17.354L15.5491 21.8943C15.5901 21.9345 15.6398 21.9645 15.6944 21.9821C15.7491 21.9997 15.807 22.0043 15.8637 21.9956C15.9221 22.0057 15.9821 22.0018 16.0387 21.9842C16.0953 21.9666 16.1469 21.9358 16.1892 21.8943L22.8897 14.7076C22.9603 14.637 23 14.5412 23 14.4413C23 14.3415 22.9603 14.2457 22.8897 14.1751V14.1751Z" fill="currentColor"></path><defs><rect width="12" height="9" fill="white" transform="translate(11 13)"></rect></defs></svg></div></x-slot:before></x-pb::button>
        @if ($elements['secondary_button'])
        <x-pb::button :pb="$pb" :button="$data['secondary_button']" class="inline-flex items-center px-4 text-(--b-text) hover:text-(--b-text) sm:px-10 rounded-full"><x-slot:before><div class="hidden"><svg width="34" height="34" viewbox="0 0 34 34" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="17" cy="17" r="15.75" fill="none" stroke="currentColor" stroke-width="2.5"></circle><path d="M22.8897 14.1751L21.825 13.1105C21.7901 13.0755 21.7487 13.0477 21.703 13.0287C21.6574 13.0098 21.6084 13 21.559 13C21.5095 13 21.4605 13.0098 21.4149 13.0287C21.3692 13.0477 21.3278 13.0755 21.2929 13.1105L15.8495 18.8567L12.7294 15.7354C12.6579 15.6639 12.5609 15.6238 12.4598 15.6238C12.3586 15.6238 12.2617 15.6639 12.1901 15.7354L11.1115 16.8148C11.04 16.8863 10.9999 16.9833 10.9999 17.0844C10.9999 17.1855 11.04 17.2825 11.1115 17.354L15.5491 21.8943C15.5901 21.9345 15.6398 21.9645 15.6944 21.9821C15.7491 21.9997 15.807 22.0043 15.8637 21.9956C15.9221 22.0057 15.9821 22.0018 16.0387 21.9842C16.0953 21.9666 16.1469 21.9358 16.1892 21.8943L22.8897 14.7076C22.9603 14.637 23 14.5412 23 14.4413C23 14.3415 22.9603 14.2457 22.8897 14.1751V14.1751Z" fill="currentColor"></path><defs><rect width="12" height="9" fill="white" transform="translate(11 13)"></rect></defs></svg></div></x-slot:before></x-pb::button>
        @endif
      </div>
    </div>
  </div>
  <div class="relative">
    <div class="container px-4 mx-auto">
      <div class="flex flex-wrap -mx-4">
        <div class="w-full lg:w-1/3 px-4 mb-16 lg:mb-0 relative">
          <div class="max-w-md mx-auto pt-18">
            @if ($elements['note'] && filled($data['note']))
            <h2 class="font-heading text-4xl text-(--b-heading) mb-4">{{ $data['note'] }}</h2>
            @endif
            @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
            <p class="text-(--b-text) mb-26">{{ $data['extra_text_2'] }}</p>
            @endif
            @if ($elements['items'] && filled($data['items']))
            @foreach ($data['items'] as $item)
            <h5 class="text-lg text-(--b-heading) mb-14">{{ $item['text'] }}</h5>
            @endforeach
            @endif
            </div>
        </div>
        @foreach ($data['plans'] as $item)
        <div class="w-full lg:w-1/3 px-4 mb-16 lg:mb-0 relative">
          <div class="max-w-md mx-auto pt-18 px-12 pb-20 bg-(--b-surface) rounded-2xl">
            <h2 class="font-heading text-4xl text-(--b-heading) mb-8">{{ $item['name'] }}</h2>
            <div class="flex mb-20">{{ $item['price'] }}</div>
            <div class="mb-20">
              <div class="flex items-center mb-14">
                <svg width="28" height="28" viewbox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <circle opacity="0.1" cx="14" cy="14" r="14" fill="currentColor"></circle>
                  <path d="M18.9172 11.914L18.1187 11.086C18.0926 11.0587 18.0615 11.0371 18.0272 11.0223C17.993 11.0076 17.9563 11 17.9192 11C17.8821 11 17.8454 11.0076 17.8111 11.0223C17.7769 11.0371 17.7458 11.0587 17.7196 11.086L13.6371 15.5552L11.297 13.1275C11.2434 13.0719 11.1706 13.0407 11.0948 13.0407C11.019 13.0407 10.9462 13.0719 10.8926 13.1275L10.0836 13.9671C10.03 14.0227 9.99988 14.0981 9.99988 14.1768C9.99988 14.2554 10.03 14.3308 10.0836 14.3865L13.4118 17.9178C13.4425 17.949 13.4798 17.9724 13.5208 17.9861C13.5618 17.9997 13.6052 18.0033 13.6478 17.9965C13.6916 18.0044 13.7366 18.0014 13.779 17.9877C13.8214 17.974 13.8601 17.9501 13.8919 17.9178L18.9172 12.3281C18.9702 12.2732 18.9999 12.1987 18.9999 12.121C18.9999 12.0434 18.9702 11.9689 18.9172 11.9139V11.914Z" fill="currentColor"></path>
                  <defs><rect width="9" height="7" fill="white" transform="translate(10 11)"></rect></defs>
                </svg>
                <span class="ml-4 text-(--b-heading) font-light">{{ $item['text'] }}</span>
              </div>
              <div class="flex items-center mb-14">
                <svg width="28" height="28" viewbox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <circle opacity="0.1" cx="14" cy="14" r="14" fill="currentColor"></circle>
                  <path d="M18.9172 11.914L18.1187 11.086C18.0926 11.0587 18.0615 11.0371 18.0272 11.0223C17.993 11.0076 17.9563 11 17.9192 11C17.8821 11 17.8454 11.0076 17.8111 11.0223C17.7769 11.0371 17.7458 11.0587 17.7196 11.086L13.6371 15.5552L11.297 13.1275C11.2434 13.0719 11.1706 13.0407 11.0948 13.0407C11.019 13.0407 10.9462 13.0719 10.8926 13.1275L10.0836 13.9671C10.03 14.0227 9.99988 14.0981 9.99988 14.1768C9.99988 14.2554 10.03 14.3308 10.0836 14.3865L13.4118 17.9178C13.4425 17.949 13.4798 17.9724 13.5208 17.9861C13.5618 17.9997 13.6052 18.0033 13.6478 17.9965C13.6916 18.0044 13.7366 18.0014 13.779 17.9877C13.8214 17.974 13.8601 17.9501 13.8919 17.9178L18.9172 12.3281C18.9702 12.2732 18.9999 12.1987 18.9999 12.121C18.9999 12.0434 18.9702 11.9689 18.9172 11.9139V11.914Z" fill="currentColor"></path>
                  <defs><rect width="9" height="7" fill="white" transform="translate(10 11)"></rect></defs>
                </svg>
                <span class="ml-4 text-(--b-heading) font-light">{{ $item['extra_text'] }}</span>
              </div>
              <div class="flex items-center">
                <svg width="28" height="28" viewbox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <circle opacity="0.1" cx="14" cy="14" r="14" fill="currentColor"></circle>
                  <path d="M18.9172 11.914L18.1187 11.086C18.0926 11.0587 18.0615 11.0371 18.0272 11.0223C17.993 11.0076 17.9563 11 17.9192 11C17.8821 11 17.8454 11.0076 17.8111 11.0223C17.7769 11.0371 17.7458 11.0587 17.7196 11.086L13.6371 15.5552L11.297 13.1275C11.2434 13.0719 11.1706 13.0407 11.0948 13.0407C11.019 13.0407 10.9462 13.0719 10.8926 13.1275L10.0836 13.9671C10.03 14.0227 9.99988 14.0981 9.99988 14.1768C9.99988 14.2554 10.03 14.3308 10.0836 14.3865L13.4118 17.9178C13.4425 17.949 13.4798 17.9724 13.5208 17.9861C13.5618 17.9997 13.6052 18.0033 13.6478 17.9965C13.6916 18.0044 13.7366 18.0014 13.779 17.9877C13.8214 17.974 13.8601 17.9501 13.8919 17.9178L18.9172 12.3281C18.9702 12.2732 18.9999 12.1987 18.9999 12.121C18.9999 12.0434 18.9702 11.9689 18.9172 11.9139V11.914Z" fill="currentColor"></path>
                  <defs><rect width="9" height="7" fill="white" transform="translate(10 11)"></rect></defs>
                </svg>
                <span class="ml-4 text-(--b-heading) font-light">{{ $item['extra_text_2'] }}</span>
              </div>
            </div>
            <div>@include('page-builder.partials.button', ['button' => $item['button'], 'class' => 'pb-btn inline-block w-full px-8 py-4 text-center font-medium'])</div>
          </div>
        </div>
        @endforeach
        </div>
    </div>
  </div>
</div>
