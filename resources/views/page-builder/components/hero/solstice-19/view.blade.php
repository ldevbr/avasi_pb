<div class="overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto relative">
    <div class="relative z-20">
      <h1 class="text-center text-(--b-heading) text-5xl lg:text-7xl font-bold font-heading mb-6 mt-14 max-w-2xl mx-auto">{{ $data['title'] }} <span class="text-(--b-accent)">{{ $data['title_highlight'] }}</span> {{ $data['title_end'] }}</h1>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="text-center text-(--b-heading) text-lg mb-10 max-w-lg mx-auto">{{ $data['subtitle'] }}</p>
      @endif
      <div class="flex justify-center lg:pb-56">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn w-full sm:w-auto text-center h-16 inline-flex items-center justify-center py-4 px-6 border shadow-sm font-bold font-heading'])</div>
      <div class="hidden lg:block absolute bottom-9 left-0 z-10">
        <div class="bg-(--b-accent)/10 rounded-3xl pt-6 px-12 relative">
          @if ($elements['image'])
          @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'w-full', 'placeholderClass' => 'w-full aspect-[4/3]'])
          @endif
          @if ($elements['note'] && filled($data['note']))
          <div class="absolute left-4 bottom-4">
            <div class="bg-(--b-heading) p-2 rounded-md text-sm font-semibold text-(--b-background)">{{ $data['note'] }}</div>
          </div>
          @endif
        </div>
      </div>
    </div>
    <div class="hidden xl:block absolute bottom-0 left-0">
      <svg xmlns="http://www.w3.org/2000/svg" width="608" height="240" viewbox="0 0 608 240" fill="none">
        <path d="M607 0.999973L607 85.222L580.193 85.222C537.767 85.2199 496.449 100.198 462.201 127.976C428.139 155.602 402.822 194.465 389.84 239L1 239L0.99999 1L607 0.999973Z" fill="currentColor" stroke="url(#paint0_linear_203_8871)" stroke-width="2"></path>
        <defs><lineargradient x1="356" y1="120" x2="438.019" y2="272.086" gradientunits="userSpaceOnUse"><stop stop-color="#FF7100" stop-opacity="0"><stop offset="1" stop-color="#FF7100"></stop></stop></lineargradient></defs>
      </svg>
    </div>
    <div class="hidden xl:block absolute bottom-0 right-0">
      <svg xmlns="http://www.w3.org/2000/svg" width="608" height="240" viewbox="0 0 608 240" fill="none">
        <path d="M1 239L0.999996 154.777L27.8065 154.777C70.233 154.779 111.551 139.802 145.799 112.024C179.861 84.3981 205.177 45.5346 218.16 0.99999L607 0.999973L607 239L1 239Z" fill="currentColor" stroke="url(#paint0_linear_203_8872)" stroke-width="2"></path>
        <defs><lineargradient x1="139.5" y1="50.4" x2="185.195" y2="150.429" gradientunits="userSpaceOnUse"><stop stop-color="#FF7100"><stop offset="1" stop-color="#FF7100" stop-opacity="0"></stop></stop></lineargradient></defs>
      </svg>
    </div>
    <div class="hidden lg:block absolute bottom-48 right-0">
      <div class="bg-(--b-accent) rounded-xl pt-4 px-6 relative">
        <div class="absolute bottom-2 left-2">
          <div class="bg-(--b-heading) p-1 rounded-md flex items-center gap-2 text-(--b-background)">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewbox="0 0 16 16" fill="none">
              <mask fill="white">
                <path d="M11.9999 11.1666C11.8933 11.1666 11.7933 11.1333 11.6999 11.0666C11.4799 10.9 11.4333 10.5866 11.5999 10.3666C12.6466 8.97331 12.6466 7.02665 11.5999 5.63331C11.4333 5.41331 11.4799 5.09998 11.6999 4.93331C11.9199 4.76665 12.2333 4.81331 12.3999 5.03331C13.7066 6.77998 13.7066 9.21998 12.3999 10.9666C12.2999 11.1 12.1533 11.1666 11.9999 11.1666Z"></path>
              </mask>
              <path d="M11.9999 11.1666C11.8933 11.1666 11.7933 11.1333 11.6999 11.0666C11.4799 10.9 11.4333 10.5866 11.5999 10.3666C12.6466 8.97331 12.6466 7.02665 11.5999 5.63331C11.4333 5.41331 11.4799 5.09998 11.6999 4.93331C11.9199 4.76665 12.2333 4.81331 12.3999 5.03331C13.7066 6.77998 13.7066 9.21998 12.3999 10.9666C12.2999 11.1 12.1533 11.1666 11.9999 11.1666Z" fill="currentColor"></path>
              <path d="M11.6999 11.0666L11.0961 11.8637L11.1073 11.8722L11.1187 11.8804L11.6999 11.0666ZM11.5999 10.3666L12.397 10.9705L12.3995 10.9673L11.5999 10.3666ZM11.5999 5.63331L12.3995 5.03269L12.397 5.02945L11.5999 5.63331ZM12.3999 5.03331L13.2007 4.43428L13.197 4.42945L12.3999 5.03331ZM12.3999 10.9666L13.1999 11.5666L13.2007 11.5657L12.3999 10.9666ZM11.9999 10.1666C12.0528 10.1666 12.108 10.1752 12.1612 10.193C12.2137 10.2105 12.2538 10.2334 12.2812 10.2529L11.1187 11.8804C11.3682 12.0586 11.6689 12.1666 11.9999 12.1666V10.1666ZM12.3038 10.2696C12.514 10.4288 12.5714 10.7403 12.397 10.9705L10.8028 9.76279C10.2951 10.433 10.4459 11.3712 11.0961 11.8637L12.3038 10.2696ZM12.3995 10.9673C13.7134 9.21812 13.7134 6.78184 12.3995 5.0327L10.8004 6.23392C11.5798 7.27145 11.5798 8.72851 10.8004 9.76603L12.3995 10.9673ZM12.397 5.02945C12.5714 5.25967 12.514 5.57119 12.3038 5.7304L11.0961 4.13622C10.4459 4.62877 10.2951 5.56695 10.8028 6.23717L12.397 5.02945ZM12.3038 5.7304C12.0736 5.90481 11.7621 5.84733 11.6028 5.63717L13.197 4.42945C12.7045 3.77929 11.7663 3.62848 11.0961 4.13622L12.3038 5.7304ZM11.5992 5.63233C12.6402 7.02384 12.6402 8.97611 11.5992 10.3676L13.2007 11.5657C14.773 9.46384 14.773 6.53611 13.2007 4.43429L11.5992 5.63233ZM11.5999 10.3666C11.6975 10.2366 11.8533 10.1666 11.9999 10.1666V12.1666C12.4533 12.1666 12.9024 11.9634 13.1999 11.5666L11.5999 10.3666Z" fill="currentColor" mask="url(#path-1-inside-1_587_1759)"></path>
              <path d="M13.2199 12.8334C13.1132 12.8334 13.0132 12.8 12.9199 12.7334C12.6999 12.5667 12.6532 12.2534 12.8199 12.0334C14.5999 9.66002 14.5999 6.34002 12.8199 3.96669C12.6532 3.74669 12.6999 3.43335 12.9199 3.26669C13.1399 3.10002 13.4532 3.14669 13.6199 3.36669C15.6666 6.09335 15.6666 9.90669 13.6199 12.6334C13.5266 12.7667 13.3732 12.8334 13.2199 12.8334Z" fill="currentColor"></path>
              <path d="M9.34659 2.52002C8.59992 2.10669 7.64659 2.21335 6.67325 2.82002L4.72659 4.04002C4.59325 4.12002 4.43992 4.16669 4.28659 4.16669H3.66659H3.33325C1.71992 4.16669 0.833252 5.05335 0.833252 6.66669V9.33335C0.833252 10.9467 1.71992 11.8334 3.33325 11.8334H3.66659H4.28659C4.43992 11.8334 4.59325 11.88 4.72659 11.96L6.67325 13.18C7.25992 13.5467 7.83325 13.7267 8.36659 13.7267C8.71325 13.7267 9.04659 13.6467 9.34659 13.48C10.0866 13.0667 10.4999 12.2067 10.4999 11.06V4.94002C10.4999 3.79335 10.0866 2.93335 9.34659 2.52002Z" fill="currentColor"></path>
            </svg>
            @if ($elements['extra_text'] && filled($data['extra_text']))
            <span class="text-sm font-semibold">{{ $data['extra_text'] }}</span>
            @endif
          </div>
        </div>
        @if ($elements['image_2'])
        @include('page-builder.partials.image', ['image' => $data['image_2'], 'class' => 'w-full', 'placeholderClass' => 'w-full aspect-[4/3]'])
        @endif
      </div>
    </div>
  </div>
</div>
