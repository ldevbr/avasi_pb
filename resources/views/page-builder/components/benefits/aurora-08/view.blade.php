<div class="relative overflow-x-clip">
  <div class="relative container px-4 mx-auto">
    <div class="flex flex-wrap -mx-4">
      <div class="w-full lg:w-5/12 px-4 mb-20 lg:mb-0">
        <div class="max-w-xs mb-10">
          @if ($elements['badge'] && filled($data['badge']))
          <span class="inline-flex items-center h-6 mb-4 px-2 text-xs uppercase font-medium text-(--b-heading) bg-(--b-surface) rounded-full">{{ $data['badge'] }}</span>
          @endif
          <h1 class="font-heading tracking-tight text-4xl sm:text-5xl font-bold text-(--b-heading) mb-4">{{ $data['title'] }}</h1>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="text-(--b-text)">{{ $data['subtitle'] }}</p>
          @endif
        </div>
        <x-pb::button :pb="$pb" :button="$data['button']" class="pb-btn-secondary sm:shrink-0 group relative w-full sm:w-auto h-12 flex sm:inline-flex items-center justify-center px-5 font-bold border shadow-md"><x-slot:after><span class="transform group-hover:translate-x-1 transition duration-300"><svg width="20" height="20" viewbox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7.5 5L12.5 10L7.5 15" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path></svg></span></x-slot:after></x-pb::button>
      </div>
      <div class="w-full lg:w-7/12 px-4">
        <div>
          <div class="flex items-center">
            @if ($elements['note'] && filled($data['note']))
            <span class="mr-6 text-sm font-medium text-(--b-text)">{{ $data['note'] }}</span>
            @endif
            <ul class="flex flex-wrap -mb-2 items-center">
              @if ($elements['secondary_button'])
              <li class="mb-2 mr-2">
                <x-pb::button :pb="$pb" :button="$data['secondary_button']" class="pb-btn-secondary inline-flex items-center h-8 px-4 border"><x-slot:before><svg width="16" height="16" viewbox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M14 2.6V13.4C14 13.7314 13.7314 14 13.4 14H2.6C2.26863 14 2 13.7314 2 13.4V2.6C2 2.26863 2.26863 2 2.6 2H13.4C13.7314 2 14 2.26863 14 2.6Z" stroke="url(#paint0_linear_3021_28405)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path><path d="M2 10.6667L6.66667 8.66666L14 12" stroke="url(#paint1_linear_3021_28405)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path><path d="M10.6667 6.66667C9.93029 6.66667 9.33333 6.06971 9.33333 5.33333C9.33333 4.59695 9.93029 4 10.6667 4C11.403 4 12 4.59695 12 5.33333C12 6.06971 11.403 6.66667 10.6667 6.66667Z" stroke="url(#paint2_linear_3021_28405)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path><defs><lineargradient x1="14.1875" y1="17.75" x2="8" y2="2" gradientunits="userSpaceOnUse"><stop stop-color="#ACE348"><stop offset="1" stop-color="#25ACA0"></stop></stop></lineargradient><lineargradient x1="1.8125" y1="7.62499" x2="2.35713" y2="12.6158" gradientunits="userSpaceOnUse"><stop stop-color="#ACE348"><stop offset="1" stop-color="#25ACA0"></stop></stop></lineargradient><lineargradient x1="12.0417" y1="3.16667" x2="10.6667" y2="6.66667" gradientunits="userSpaceOnUse"><stop stop-color="#ACE348"><stop offset="1" stop-color="#25ACA0"></stop></stop></lineargradient></defs></svg></x-slot:before></x-pb::button>
              </li>
              @endif
              @if ($elements['link'])
              <li class="mb-2 mr-2">
                <x-pb::button :pb="$pb" :button="$data['link']" class="pb-btn-secondary inline-flex items-center h-8 px-4 border"><x-slot:before><svg width="16" height="16" viewbox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M14 2.6V13.4C14 13.7314 13.7314 14 13.4 14H2.6C2.26863 14 2 13.7314 2 13.4V2.6C2 2.26863 2.26863 2 2.6 2H13.4C13.7314 2 14 2.26863 14 2.6Z" stroke="url(#paint0_linear_3021_28409)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path><path d="M6.89768 5.84631C6.49769 5.61774 6 5.90656 6 6.36725V9.63277C6 10.0935 6.49769 10.3823 6.89768 10.1537L9.75501 8.52096C10.1581 8.29062 10.1581 7.7094 9.75501 7.47906L6.89768 5.84631Z" stroke="url(#paint1_linear_3021_28409)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path><defs><lineargradient x1="14.1875" y1="17.75" x2="8" y2="2" gradientunits="userSpaceOnUse"><stop stop-color="#ACE348"><stop offset="1" stop-color="#25ACA0"></stop></stop></lineargradient><lineargradient x1="5.92708" y1="3.66668" x2="8.94636" y2="10.3914" gradientunits="userSpaceOnUse"><stop stop-color="#ACE348"><stop offset="1" stop-color="#25ACA0"></stop></stop></lineargradient></defs></svg></x-slot:before></x-pb::button>
              </li>
              @endif
              @if ($elements['link_2'])
              <li class="mb-2 mr-2">
                <x-pb::button :pb="$pb" :button="$data['link_2']" class="pb-btn-secondary inline-flex items-center h-8 px-4 border"><x-slot:before><svg width="16" height="16" viewbox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12 2L4 2C2.89543 2 2 2.89543 2 4L2 12C2 13.1046 2.89543 14 4 14H12C13.1046 14 14 13.1046 14 12V4C14 2.89543 13.1046 2 12 2Z" stroke="url(#paint0_linear_3021_28415)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path><path d="M4.66699 4.66666L11.3337 4.66666" stroke="url(#paint1_linear_3021_28415)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path><path d="M4.66699 8L11.3337 8" stroke="url(#paint2_linear_3021_28415)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path><path d="M4.66699 11.3333L8.66699 11.3333" stroke="url(#paint3_linear_3021_28415)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path><defs><lineargradient x1="-1.75" y1="1.8125" x2="14" y2="8" gradientunits="userSpaceOnUse"><stop stop-color="#ACE348"><stop offset="1" stop-color="#25ACA0"></stop></stop></lineargradient><lineargradient x1="2.58366" y1="4.68228" x2="3.8688" y2="1.31644" gradientunits="userSpaceOnUse"><stop stop-color="#ACE348"><stop offset="1" stop-color="#25ACA0"></stop></stop></lineargradient><lineargradient x1="2.58366" y1="8.01562" x2="3.8688" y2="4.64978" gradientunits="userSpaceOnUse"><stop stop-color="#ACE348"><stop offset="1" stop-color="#25ACA0"></stop></stop></lineargradient><lineargradient x1="3.41699" y1="11.349" x2="5.16378" y2="8.60402" gradientunits="userSpaceOnUse"><stop stop-color="#ACE348"><stop offset="1" stop-color="#25ACA0"></stop></stop></lineargradient></defs></svg></x-slot:before></x-pb::button>
              </li>
              @endif
              @if ($elements['link_3'])
              <li class="mb-2 mr-2">
                <x-pb::button :pb="$pb" :button="$data['link_3']" class="pb-btn-secondary inline-flex items-center h-8 px-4 border"><x-slot:before><svg width="16" height="16" viewbox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M2.66699 4V2.6C2.66699 2.26863 2.93562 2 3.26699 2H12.7337C13.065 2 13.3337 2.26863 13.3337 2.6V4" stroke="url(#paint0_linear_3021_28422)" stroke-width="1.5" stroke-linecap="round"></path><path d="M2.66699 12V13.4C2.66699 13.7314 2.93562 14 3.26699 14H12.7337C13.065 14 13.3337 13.7314 13.3337 13.4V12" stroke="url(#paint1_linear_3021_28422)" stroke-width="1.5" stroke-linecap="round"></path><path d="M10.333 10V6H12.333" stroke="url(#paint2_linear_3021_28422)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path><path d="M10.333 8H11.6663" stroke="url(#paint3_linear_3021_28422)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path><path d="M8 10L8 6" stroke="url(#paint4_linear_3021_28422)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path><path d="M5.66699 6H3.66699L3.66699 10L5.66699 10V8.4" stroke="url(#paint5_linear_3021_28422)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path><defs><lineargradient x1="2.50033" y1="1.375" x2="2.72232" y2="4.38878" gradientunits="userSpaceOnUse"><stop stop-color="#ACE348"><stop offset="1" stop-color="#25ACA0"></stop></stop></lineargradient><lineargradient x1="2.50033" y1="14.625" x2="2.72232" y2="11.6112" gradientunits="userSpaceOnUse"><stop stop-color="#ACE348"><stop offset="1" stop-color="#25ACA0"></stop></stop></lineargradient><lineargradient x1="9.70801" y1="10.0625" x2="12.6256" y2="9.48941" gradientunits="userSpaceOnUse"><stop stop-color="#ACE348"><stop offset="1" stop-color="#25ACA0"></stop></stop></lineargradient><lineargradient x1="9.91634" y1="8.01562" x2="11.5015" y2="7.1853" gradientunits="userSpaceOnUse"><stop stop-color="#ACE348"><stop offset="1" stop-color="#25ACA0"></stop></stop></lineargradient><lineargradient x1="7.6875" y1="10.0625" x2="9.18809" y2="9.91512" gradientunits="userSpaceOnUse"><stop stop-color="#ACE348"><stop offset="1" stop-color="#25ACA0"></stop></stop></lineargradient><lineargradient x1="3.04199" y1="10.0625" x2="5.95955" y2="9.48941" gradientunits="userSpaceOnUse"><stop stop-color="#ACE348"><stop offset="1" stop-color="#25ACA0"></stop></stop></lineargradient></defs></svg></x-slot:before></x-pb::button>
              </li>
              @endif
              @if ($elements['link_4'])
              <li class="mb-2">
                <x-pb::button :pb="$pb" :button="$data['link_4']" class="pb-btn-secondary inline-flex items-center h-8 px-4 border"><x-slot:before><svg width="16" height="16" viewbox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M9 4L6.66667 12.3333M4.33333 5.66667L2 8L4.33333 10.3333M11.6667 5.66667L14 8L11.6667 10.3333" stroke="url(#paint0_linear_3021_28440)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path><defs><lineargradient x1="1.8125" y1="1.39583" x2="5.01836" y2="13.1468" gradientunits="userSpaceOnUse"><stop stop-color="#ACE348"><stop offset="1" stop-color="#25ACA0"></stop></stop></lineargradient></defs></svg></x-slot:before></x-pb::button>
              </li>
              @endif
            </ul>
          </div>
          @if ($elements['image'])
          @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'block w-full', 'placeholderClass' => 'block w-full aspect-[4/3]'])
          @endif
        </div>
      </div>
    </div>
  </div>
</div>
