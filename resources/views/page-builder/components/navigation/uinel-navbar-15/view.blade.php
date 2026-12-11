<div class="overflow-hidden overflow-x-clip">
  <div class="px-6 lg:px-12 py-6 bg-(--b-surface)">
    <nav class="flex justify-between">
      <div class="flex w-full items-center">
        <span class="inline-block text-(--b-text) hover:text-(--b-text)">
          <svg width="17" height="18" viewbox="0 0 17 18" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M1.22603 16.1331L5.22266 11.6871" stroke="currentColor" stroke-width="2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
            <path d="M9.82614 12.5306C13.0093 12.5306 15.5898 9.94935 15.5898 6.76528C15.5898 3.5812 13.0093 1 9.82614 1C6.64297 1 4.0625 3.5812 4.0625 6.76528C4.0625 9.94935 6.64297 12.5306 9.82614 12.5306Z" stroke="currentColor" stroke-width="2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
          </svg>
        </span>
        <ul class="hidden xl:flex px-4 ml-80 2xl:ml-96 mr-auto">
          <li class="mr-14">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'inline-block font-heading text-sm font-medium text-(--b-text) hover:text-(--b-text) leading-6'])</li>
          @if ($elements['secondary_button'])
          <li class="mr-14">
            <x-pb::button :pb="$pb" :button="$data['secondary_button']" class="inline-flex items-center text-sm font-heading font-medium text-(--b-text) hover:text-(--b-text) leading-6"><x-slot:after><svg width="8" height="5" viewbox="0 0 8 5" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M6.97291 0.193232C7.20854 -0.0644107 7.58938 -0.0644107 7.82328 0.193232C8.05804 0.450875 8.05978 0.867141 7.82328 1.12478L4.42529 4.80677C4.19053 5.06441 3.81056 5.06441 3.57406 4.80677L0.176073 1.12478C-0.0586909 0.868102 -0.0586909 0.450875 0.176073 0.193232C0.411706 -0.0644107 0.792544 -0.0644107 1.02644 0.193232L4.00098 3.21284L6.97291 0.193232Z" fill="currentColor"></path></svg></x-slot:after></x-pb::button>
          </li>
          @endif
          @if ($elements['link'])
          <li class="mr-14">@include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'inline-block font-heading text-sm font-medium text-(--b-text) hover:text-(--b-text) leading-6'])</li>
          @endif
        </ul>
        <div class="hidden xl:flex items-center">
          <span class="relative inline-block text-(--b-text) hover:text-(--b-text)">
            @if ($elements['note'] && filled($data['note']))
            <div class="absolute bottom-0 right-0 flex items-center justify-center -mr-2 -mb-1 w-4 h-4 text-xs text-(--b-button-text) bg-(--b-accent) rounded-full">{{ $data['note'] }}</div>
            @endif
            <svg class="h-5" width="20" height="23" viewbox="0 0 20 23" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M17.5219 18.016H2.70312V8.5933C2.70313 6.719 3.48375 4.92147 4.87328 3.59614C6.2628 2.27081 8.1474 1.52625 10.1125 1.52625C12.0776 1.52625 13.9622 2.27081 15.3517 3.59614C16.7412 4.92147 17.5219 6.719 17.5219 8.5933V18.016Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
              <path d="M1 18.0121H19" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
              <path d="M8.87891 22H10.8789" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
          </span>
          <div class="shrink-0 w-px h-10 bg-(--b-surface) ml-8 mr-8"></div>
          @if ($elements['link_2'])
          <x-pb::button :pb="$pb" :button="$data['link_2']" class="flex mr-10 items-center text-(--b-text) hover:text-(--b-text)"><x-slot:after><svg width="8" height="5" viewbox="0 0 8 5" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M6.97291 0.193232C7.20854 -0.0644107 7.58938 -0.0644107 7.82328 0.193232C8.05804 0.450875 8.05978 0.867141 7.82328 1.12478L4.42529 4.80677C4.19053 5.06441 3.81056 5.06441 3.57406 4.80677L0.176073 1.12478C-0.0586909 0.868102 -0.0586909 0.450875 0.176073 0.193232C0.411706 -0.0644107 0.792544 -0.0644107 1.02644 0.193232L4.00098 3.21284L6.97291 0.193232Z" fill="currentColor"></path></svg></x-slot:after></x-pb::button>
          @endif
          @if ($elements['link_3'])
          @include('page-builder.partials.button', ['button' => $data['link_3'], 'class' => 'pb-btn-secondary inline-block uppercase text-sm font-bold font-body border-2 py-3 px-5 tracking-wide'])
          @endif
        </div>
      </div>
      <span class="navbar-burger self-center xl:hidden">
        <svg width="25" height="16" viewbox="0 0 25 16" fill="none" xmlns="http://www.w3.org/2000/svg"><rect width="25" height="2" fill="currentColor"></rect><rect y="14" width="25" height="2" fill="currentColor"></rect></svg>
      </span>
    </nav>
  </div>
  <div class="h-8 xl:h-14 bg-(--b-surface)"></div>
</div>
