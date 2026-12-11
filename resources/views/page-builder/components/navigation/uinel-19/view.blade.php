<div class="overflow-x-clip">
  <div class="px-6 lg:px-12 py-6 bg-(--b-surface)">
    <nav class="flex justify-between">
      <div class="flex w-full items-center">
        @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
        <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-12">
        @else
        <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
        @endif
        <ul class="hidden xl:flex px-4 ml-14 2xl:ml-40 mr-auto">
          <li class="mr-8 2xl:mr-14">
            @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'flex items-center font-heading font-medium text-(--b-background) hover:text-(--b-background)'])
          </li>
          @if ($elements['secondary_button'])
          <li class="mr-8 2xl:mr-14">
            @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'flex items-center font-heading font-medium text-(--b-background) hover:text-(--b-background)'])
          </li>
          @endif
          @if ($elements['link'])
          <li class="mr-8 2xl:mr-14">
            @include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'flex items-center font-heading font-medium text-(--b-background) hover:text-(--b-background)'])
          </li>
          @endif
          @if ($elements['link_2'])
          <li class="mr-8 2xl:mr-14">
            <x-pb::button :pb="$pb" :button="$data['link_2']" class="flex items-center font-heading font-medium text-(--b-background) hover:text-(--b-background)"><x-slot:after><svg width="8" height="5" viewbox="0 0 8 5" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M6.97291 0.193232C7.20854 -0.0644107 7.58938 -0.0644107 7.82328 0.193232C8.05804 0.450875 8.05978 0.867141 7.82328 1.12478L4.42529 4.80677C4.19053 5.06441 3.81056 5.06441 3.57406 4.80677L0.176073 1.12478C-0.0586909 0.868102 -0.0586909 0.450875 0.176073 0.193232C0.411706 -0.0644107 0.792544 -0.0644107 1.02644 0.193232L4.00098 3.21284L6.97291 0.193232Z" fill="currentColor"></path></svg></x-slot:after></x-pb::button>
          </li>
          @endif
          @if ($elements['link_3'])
          <li>
            <x-pb::button :pb="$pb" :button="$data['link_3']" class="flex items-center font-heading font-medium text-(--b-background) hover:text-(--b-background)"><x-slot:after><svg width="8" height="5" viewbox="0 0 8 5" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M6.97291 0.193232C7.20854 -0.0644107 7.58938 -0.0644107 7.82328 0.193232C8.05804 0.450875 8.05978 0.867141 7.82328 1.12478L4.42529 4.80677C4.19053 5.06441 3.81056 5.06441 3.57406 4.80677L0.176073 1.12478C-0.0586909 0.868102 -0.0586909 0.450875 0.176073 0.193232C0.411706 -0.0644107 0.792544 -0.0644107 1.02644 0.193232L4.00098 3.21284L6.97291 0.193232Z" fill="currentColor"></path></svg></x-slot:after></x-pb::button>
          </li>
          @endif
        </ul>
        <div class="hidden xl:flex items-center">
          <span class="relative inline-block text-(--b-text) hover:text-(--b-text)">
            @if ($elements['note'] && filled($data['note']))
            <div class="absolute bottom-0 right-0 flex items-center justify-center -mr-2 -mb-1 w-4 h-4 text-xs text-(--b-button-text) bg-(--b-accent) rounded-full">{{ $data['note'] }}</div>
            @endif
            <svg width="20" height="23" viewbox="0 0 20 23" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M17.5219 18.016H2.70312V8.5933C2.70313 6.719 3.48375 4.92147 4.87328 3.59614C6.2628 2.27081 8.1474 1.52625 10.1125 1.52625C12.0776 1.52625 13.9622 2.27081 15.3517 3.59614C16.7412 4.92147 17.5219 6.719 17.5219 8.5933V18.016Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
              <path d="M1 18.0121H19" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
              <path d="M8.87891 22H10.8789" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
          </span>
          <div class="shrink-0 w-px h-12 bg-(--b-surface)/50 ml-9 mr-10"></div>
          <span class="flex items-center text-(--b-text) hover:text-(--b-text)">
            <div class="mr-6 text-right">
              @if ($elements['extra_text'] && filled($data['extra_text']))
              <span class="block font-heading font-medium leading-tight text-(--b-background)">{{ $data['extra_text'] }}</span>
              @endif
              @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
              <span class="font-heading font-medium text-xs text-(--b-text) uppercase leading-tight">{{ $data['extra_text_2'] }}</span>
              @endif
            </div>
            <svg width="8" height="5" viewbox="0 0 8 5" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M6.97291 0.193232C7.20854 -0.0644107 7.58938 -0.0644107 7.82328 0.193232C8.05804 0.450875 8.05978 0.867141 7.82328 1.12478L4.42529 4.80677C4.19053 5.06441 3.81056 5.06441 3.57406 4.80677L0.176073 1.12478C-0.0586909 0.868102 -0.0586909 0.450875 0.176073 0.193232C0.411706 -0.0644107 0.792544 -0.0644107 1.02644 0.193232L4.00098 3.21284L6.97291 0.193232Z" fill="currentColor"></path>
            </svg>
          </span>
        </div>
      </div>
    </nav>
  </div>
  <div class="hidden xl:block px-6 lg:px-12 py-6 bg-(--b-surface)">
    <ul class="flex items-center">
      <li class="flex items-center">
        @if ($elements['link_4'])
        @include('page-builder.partials.button', ['button' => $data['link_4'], 'class' => 'text-sm text-(--b-text) hover:text-(--b-text) font-heading font-medium'])
        @endif
        <span class="inline-block mx-4">
          <svg width="4" height="4" viewbox="0 0 4 4" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="2" cy="2" r="2" fill="currentColor"></circle></svg>
        </span>
      </li>
      <li class="flex items-center">
        @if ($elements['link_5'])
        @include('page-builder.partials.button', ['button' => $data['link_5'], 'class' => 'text-sm text-(--b-text) hover:text-(--b-text) font-heading font-medium'])
        @endif
        <span class="inline-block mx-4">
          <svg width="4" height="4" viewbox="0 0 4 4" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="2" cy="2" r="2" fill="currentColor"></circle></svg>
        </span>
      </li>
      <li class="flex items-center">
        @if ($elements['link_6'])
        @include('page-builder.partials.button', ['button' => $data['link_6'], 'class' => 'text-sm text-(--b-text) hover:text-(--b-text) font-heading font-medium'])
        @endif
        <span class="inline-block mx-4">
          <svg width="4" height="4" viewbox="0 0 4 4" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="2" cy="2" r="2" fill="currentColor"></circle></svg>
        </span>
      </li>
      <li class="flex items-center">
        @if ($elements['link_7'])
        @include('page-builder.partials.button', ['button' => $data['link_7'], 'class' => 'text-sm text-(--b-text) hover:text-(--b-text) font-heading font-medium'])
        @endif
        <span class="inline-block mx-4">
          <svg width="4" height="4" viewbox="0 0 4 4" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="2" cy="2" r="2" fill="currentColor"></circle></svg>
        </span>
      </li>
      @if ($elements['link_8'])
      <li class="flex items-center">@include('page-builder.partials.button', ['button' => $data['link_8'], 'class' => 'text-sm text-(--b-text) hover:text-(--b-text) font-heading font-medium'])</li>
      @endif
    </ul>
  </div>
</div>
