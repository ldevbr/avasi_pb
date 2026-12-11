<div class="relative overflow-hidden overflow-x-clip">
  <div class="relative container mx-auto px-4">
    <div class="flex flex-wrap items-center -mx-4 mb-20">
      @if ($elements['images'] && filled($data['images']))
      <div class="relative w-full lg:w-1/2 px-4 order-last lg:order-first">
        <div class="relative max-w-md xl:max-w-xl mx-auto lg:mx-0 pr-6">
          @foreach ($data['images'] as $item)
          @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'relative z-10 block w-full', 'placeholderClass' => 'relative z-10 block w-full aspect-[4/3]'])
          @endforeach
          </div>
      </div>
      @endif
      <div class="relative w-full lg:w-1/2 px-4 mb-20 lg:mb-0">
        <div class="max-w-sm sm:max-w-xl">
          @if ($elements['badge'] && filled($data['badge']))
          <span class="inline-flex items-center px-3.5 h-7 mb-8 text-xs font-medium text-(--b-heading) leading-6 bg-gradient-tag rounded-full">{{ $data['badge'] }}</span>
          @endif
          <h2 class="font-heading text-4xl sm:text-5xl sm:text-6xl md:text-7xl font-medium text-(--b-heading) tracking-tight mb-8">{{ $data['title'] }}</h2>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="text-xl text-(--b-text) mb-8">{{ $data['subtitle'] }}</p>
          @endif
          <x-pb::button :pb="$pb" :button="$data['button']" class="pb-btn-secondary group inline-flex h-14 px-7 items-center justify-center text-base font-medium bg-transparent border-2"><x-slot:after><span class="group-hover:animate-none"><svg width="24" height="24" viewbox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M11.9999 11C11.8021 11 11.6088 11.0586 11.4443 11.1685C11.2799 11.2784 11.1517 11.4346 11.076 11.6173C11.0003 11.8 10.9805 12.0011 11.0191 12.1951C11.0577 12.3891 11.153 12.5673 11.2928 12.7071C11.4327 12.847 11.6108 12.9422 11.8048 12.9808C11.9988 13.0194 12.1999 12.9996 12.3826 12.9239C12.5653 12.8482 12.7215 12.72 12.8314 12.5556C12.9413 12.3911 12.9999 12.1978 12.9999 12C12.9999 11.7348 12.8946 11.4804 12.707 11.2929C12.5195 11.1054 12.2651 11 11.9999 11ZM19.6199 12L19.7299 11.86C21.0799 10 21.3999 8.29 20.6599 7C19.9199 5.71 18.2599 5.14 15.9999 5.37H15.8199C14.9099 3.3 13.5599 2 11.9999 2C10.4399 2 9.08991 3.3 8.18991 5.4L7.99991 5.37C5.73991 5.14 4.07991 5.71 3.33991 7C2.59991 8.29 2.91991 10 4.26991 11.86L4.37991 12L4.26991 12.14C2.91991 14 2.59991 15.71 3.33991 17C3.99991 18.1 5.26991 18.68 6.99991 18.68C7.30991 18.68 7.62991 18.68 7.99991 18.63H8.17991C9.08991 20.7 10.4399 22 11.9999 22C13.5599 22 14.9099 20.7 15.8099 18.6H15.9899C16.3299 18.6 16.6499 18.65 16.9899 18.65C18.7599 18.65 20.0599 18.07 20.6899 16.97C21.4299 15.68 21.1099 13.97 19.7599 12.11L19.6199 12ZM5.06991 8C5.31991 7.56 6.06991 7.32 7.06991 7.32H7.55991C7.40321 7.93517 7.2863 8.5598 7.20991 9.19C6.70045 9.57537 6.21613 9.99288 5.75991 10.44C4.99991 9.44 4.77991 8.5 5.06991 8ZM5.06991 16C4.77991 15.5 5.06991 14.56 5.73991 13.53C6.19613 13.9771 6.68045 14.3946 7.18991 14.78C7.26631 15.4135 7.38322 16.0415 7.53991 16.66C6.29991 16.74 5.35991 16.5 5.06991 16ZM11.9999 4C12.5599 4 13.2299 4.66 13.7999 5.83C13.189 6.00731 12.5881 6.21762 11.9999 6.46C11.4117 6.21762 10.8109 6.00731 10.1999 5.83C10.7699 4.66 11.4399 4 11.9999 4ZM11.9999 20C11.4399 20 10.7699 19.34 10.1999 18.17C10.8109 17.9927 11.4117 17.7824 11.9999 17.54C12.5881 17.7824 13.189 17.9927 13.7999 18.17C13.2299 19.34 12.5599 20 11.9999 20ZM14.9299 13.69C14.4699 14.01 13.9999 14.31 13.4999 14.6C12.9999 14.89 12.4999 15.15 11.9999 15.38C11.4999 15.1467 10.9999 14.8867 10.4999 14.6C9.99991 14.31 9.49991 14.01 9.06991 13.69C8.99991 13.15 8.99991 12.59 8.99991 12C8.99991 11.41 8.99991 10.85 9.06991 10.31C9.52991 9.99 9.99991 9.69 10.4999 9.4C10.9999 9.11 11.4999 8.85 11.9999 8.62C12.4999 8.85333 12.9999 9.11333 13.4999 9.4C13.9999 9.69 14.4999 9.99 14.9299 10.31C14.9299 10.85 14.9999 11.41 14.9999 12C14.9999 12.59 14.9999 13.15 14.9299 13.69ZM18.9299 16C18.6399 16.5 17.6999 16.75 16.4599 16.66C16.6166 16.0415 16.7335 15.4135 16.8099 14.78C17.3194 14.3946 17.8037 13.9771 18.2599 13.53C18.9999 14.56 19.2199 15.5 18.9299 16ZM18.2599 10.47C17.8037 10.0229 17.3194 9.60537 16.8099 9.22C16.7335 8.5898 16.6166 7.96517 16.4599 7.35H16.9499C17.9499 7.35 18.6799 7.59 18.9499 8.03C19.2199 8.47 18.9999 9.44 18.2599 10.47Z" fill="currentColor"></path></svg></span></x-slot:after></x-pb::button>
        </div>
      </div>
    </div>
    <div class="flex flex-wrap -mx-4 -mb-12 items-start">
      @foreach ($data['benefits'] as $item)
      <div class="w-full md:w-1/2 lg:w-1/4 px-4 mb-12">
        <div class="max-w-md mx-auto md:max-w-none pt-8 border-t-2 border-(--b-text)/20">
          <div class="flex mb-3 items-center justify-center h-8 w-8 rounded-full bg-(--b-accent)">
            <svg width="16" height="16" viewbox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M7.78668 11.2865L10.5 13.9999L11.6933 12.8065C11.7628 12.7373 11.8162 12.6536 11.8496 12.5615C11.883 12.4693 11.8957 12.3708 11.8867 12.2732L11.4533 7.5332" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
              <path d="M6.24665 3.14L5.33331 4.08667M6.24665 11.64C6.30862 11.7025 6.38236 11.7521 6.46359 11.7859C6.54483 11.8198 6.63197 11.8372 6.71998 11.8372C6.80799 11.8372 6.89512 11.8198 6.97636 11.7859C7.0576 11.7521 7.13134 11.7025 7.19331 11.64L12.4666 6.36667C13.4475 5.38503 13.999 4.05438 14 2.66667C14 2.48986 13.9297 2.32029 13.8047 2.19526C13.6797 2.07024 13.5101 2 13.3333 2C11.9456 2.00101 10.615 2.55245 9.63331 3.53333L4.35998 8.80667C4.29749 8.86864 4.2479 8.94238 4.21405 9.02362C4.18021 9.10486 4.16278 9.19199 4.16278 9.28C4.16278 9.36801 4.18021 9.45515 4.21405 9.53638C4.2479 9.61762 4.29749 9.69136 4.35998 9.75333L6.24665 11.64ZM11.9133 10.6667L12.86 9.72667L11.9133 10.6667Z" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
              <path d="M8.5 4.54649L3.72667 4.11315C3.62902 4.10417 3.5306 4.11684 3.43841 4.15026C3.34622 4.18368 3.26254 4.23702 3.19333 4.30649L2 5.49982L4.72667 8.22649" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
          </div>
          <span class="text-xl font-medium text-(--b-text)">{{ $item['title'] }}</span>
        </div>
      </div>
      @endforeach
      <div class="w-full md:w-1/2 lg:w-1/4 px-4 mb-12">
        <div class="max-w-md mx-auto md:max-w-none pt-8 border-t-2 border-(--b-accent)">
          <div class="flex mb-3 items-center justify-center h-8 w-8 rounded-full bg-(--b-accent)">
            <svg width="16" height="16" viewbox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M4 6C4 3.79086 5.79086 2 8 2V2C10.2091 2 12 3.79086 12 6V10C12 12.2091 10.2091 14 8 14V14C5.79086 14 4 12.2091 4 10V6Z" stroke="white" stroke-width="1.5" stroke-linejoin="round"></path>
              <path d="M8 4.66699L8 7.33366" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
          </div>
          @if ($elements['note'] && filled($data['note']))
          <span class="block text-xl font-medium text-(--b-heading) mb-3">{{ $data['note'] }}</span>
          @endif
          @if ($elements['extra_text'] && filled($data['extra_text']))
          <p class="text-sm text-(--b-text) leading-6">{{ $data['extra_text'] }}</p>
          @endif
        </div>
      </div>
      </div>
  </div>
</div>
