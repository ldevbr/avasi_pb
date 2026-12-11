<div class="relative overflow-x-clip">
  <div class="relative z-10">
    <div class="px-4 text-center mb-16">
      <div class="w-full lg:w-9/12 mx-auto">
        <div class="max-w-4xl mx-auto">
          <h2 class="mt-8 mb-6 text-4xl lg:text-5xl font-bold text-(--b-heading) lg:text-(--b-accent)">{{ $data['title'] }}</h2>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="max-w-xl mx-auto mb-10 text-lg text-(--b-heading) lg:text-(--b-text)">{{ $data['subtitle'] }}</p>
          @endif
          @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-block w-full md:w-auto py-5 px-8 text-sm font-bold uppercase'])
        </div>
      </div>
    </div>
    <div class="max-w-5xl mx-auto bg-(--b-accent) border border-(--b-button-text)/20">
      <div class="flex flex-wrap">
        @if ($elements['items'] && filled($data['items']))
        @foreach ($data['items'] as $item)
        <div class="w-full lg:w-1/3 py-10 px-8 text-center border-b lg:border-b-0 lg:border-r border-(--b-button-text)/20">
          <svg class="mx-auto mb-4 text-(--b-button-text) w-8 h-8" viewbox="0 0 32 33" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
            <g clip-path="url(#clip0)">
              <path d="M16 0.585571L0 16.3722L16 32.1589L32 16.3722L16 0.585571ZM3.7708 16.3722L16 4.30609L21.172 9.40913L19.2864 11.2696L16 8.0278L7.5428 16.3722L10.828 19.6148L8.9424 21.4753L3.7708 16.3722ZM20.6876 16.3722L16 20.9985L11.3136 16.3722L16 11.7483L20.6876 16.3722ZM10.828 23.3357L12.7136 21.4753L16 24.7167L24.4584 16.3722L21.172 13.1297L23.0576 11.2692L28.2292 16.3722L16 28.4384L10.828 23.3357Z"></path>
            </g>
            <defs><clippath><rect width="32" height="32" fill="white" transform="translate(0 0.638916)"></rect></clippath></defs>
          </svg>
          <h3 class="mb-1 text-lg text-(--b-button-text) font-semibold uppercase">{{ $item['title'] }}</h3>
          <p class="text-(--b-button-text)">{{ $item['text'] }}</p>
        </div>
        @endforeach
        @endif
        <div class="w-full lg:w-1/3 border-b lg:border-b-0 lg:border-r border-(--b-button-text)/20">
          <div class="py-10 px-8 text-center">
            <svg class="mx-auto mb-4 text-(--b-button-text) w-8 h-8" viewbox="0 0 32 33" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
              <path d="M17.3333 0V2.66556C24.0733 3.33474 29.3333 9.01918 29.3333 15.9328C29.3333 22.8453 24.0733 28.5293 17.3333 29.1985V31.8657C25.5457 31.1877 32.0001 24.3183 32.0001 15.9328C32.0001 7.54619 25.5457 0.679536 17.3333 0Z"></path>
              <path d="M14.6668 29.1985C7.9296 28.5293 2.6668 22.8453 2.6668 15.9328C2.6668 9.01958 7.9296 3.33474 14.6668 2.66556V0C6.456 0.679536 0 7.54619 0 15.9328C0 24.3183 6.456 31.1877 14.6668 31.8657V29.1985Z"></path>
              <path d="M8.12006 14.6052C8.75526 10.8383 12.0365 7.9664 16.0001 7.9664C19.9637 7.9664 23.2449 10.8383 23.8801 14.6052H26.5741C25.9181 9.36689 21.4405 5.31079 16.0001 5.31079C10.5625 5.31079 6.08326 9.36689 5.42566 14.6052H8.12006Z"></path>
              <path d="M23.88 17.2605C23.2448 21.0258 19.9636 23.8993 16 23.8993C12.0364 23.8993 8.75522 21.0258 8.12002 17.2605H5.42603C6.08323 22.4988 10.5624 26.5549 16 26.5549C21.4404 26.5549 25.918 22.4988 26.5744 17.2605H23.88Z"></path>
              <path d="M15.9999 10.6221C13.0547 10.6221 10.6667 13 10.6667 15.9329C10.6667 18.8657 13.0547 21.2437 15.9999 21.2437C18.9463 21.2437 21.3331 18.8657 21.3331 15.9329C21.3331 13 18.9463 10.6221 15.9999 10.6221ZM15.9999 18.5885C14.5271 18.5885 13.3331 17.3995 13.3331 15.9329C13.3331 14.4663 14.5271 13.2773 15.9999 13.2773C17.4739 13.2773 18.6667 14.4663 18.6667 15.9329C18.6667 17.3995 17.4739 18.5885 15.9999 18.5885Z"></path>
            </svg>
            @if ($elements['note'] && filled($data['note']))
            <h3 class="mb-1 text-lg text-(--b-button-text) font-semibold uppercase">{{ $data['note'] }}</h3>
            @endif
            @if ($elements['extra_text'] && filled($data['extra_text']))
            <p class="text-(--b-button-text)">{{ $data['extra_text'] }}</p>
            @endif
          </div>
        </div>
        </div>
    </div>
  </div>
</div>
