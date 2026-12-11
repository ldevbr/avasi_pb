<div class="relative overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap -mx-4">
      <div class="w-full md:w-1/2 lg:w-5/12 px-4 mb-20 lg:mb-0">
        <div class="max-w-xs mb-10">
          @if ($elements['badge'] && filled($data['badge']))
          <span class="inline-flex items-center h-6 mb-4 px-2 text-xs uppercase font-medium text-(--b-button-text) bg-(--b-accent) rounded-full">{{ $data['badge'] }}</span>
          @endif
          <h1 class="font-heading tracking-tight text-4xl sm:text-5xl font-bold text-(--b-heading) mb-4">{{ $data['title'] }}</h1>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="text-(--b-heading) mb-10">{{ $data['subtitle'] }}</p>
          @endif
          <ul>
            <li class="flex mb-5 items-center">
              <div class="flex items-center justify-center w-8 h-8 mr-3 p-px rounded-full bg-linear-to-br from-(--b-accent) to-(--b-accent)">
                <div class="flex items-center justify-center bg-(--b-accent) h-full w-full rounded-full">
                  <svg width="16" height="16" viewbox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M2 11.6V4.4C2 4.29391 2.04214 4.19217 2.11716 4.11716C2.19217 4.04214 2.29391 4 2.4 4H11.1193C11.2527 4 11.378 4.06667 11.4527 4.178L13.8527 7.778C13.8965 7.84373 13.9199 7.92098 13.9199 8C13.9199 8.07902 13.8965 8.15627 13.8527 8.222L11.4527 11.822C11.4161 11.8768 11.3665 11.9218 11.3083 11.9528C11.2502 11.9839 11.1853 12.0001 11.1193 12H2.4C2.34747 12 2.29546 11.9897 2.24693 11.9696C2.1984 11.9495 2.1543 11.92 2.11716 11.8828C2.08001 11.8457 2.05055 11.8016 2.03045 11.7531C2.01035 11.7045 2 11.6525 2 11.6Z" stroke="url(#paint0_linear_3018_20784)" stroke-width="1.5"></path>
                    <defs><lineargradient x1="1.81375" y1="1.5" x2="4.80178" y2="12.8327" gradientunits="userSpaceOnUse"><stop stop-color="#ACE348"><stop offset="1" stop-color="#25ACA0"></stop></stop></lineargradient></defs>
                  </svg>
                </div>
              </div>
              @if ($elements['extra_text'] && filled($data['extra_text']))
              <span class="font-semibold text-(--b-heading)">{{ $data['extra_text'] }}</span>
              @endif
            </li>
            @foreach ($data['benefits'] as $item)
            <li class="flex mb-5 items-center">
              <div class="flex items-center justify-center w-8 h-8 mr-3 rounded-full border border-(--b-text)/20">
                <svg width="16" height="16" viewbox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <g clip-path="url(#clip0_3018_20789)">
                    <path d="M3.33333 2.66667H6L8 4.66667H12.6667C13.0203 4.66667 13.3594 4.80715 13.6095 5.0572C13.8595 5.30724 14 5.64638 14 6.00001V11.3333C14 11.687 13.8595 12.0261 13.6095 12.2761C13.3594 12.5262 13.0203 12.6667 12.6667 12.6667H3.33333C2.97971 12.6667 2.64057 12.5262 2.39052 12.2761C2.14048 12.0261 2 11.687 2 11.3333V4.00001C2 3.64638 2.14048 3.30724 2.39052 3.0572C2.64057 2.80715 2.97971 2.66667 3.33333 2.66667Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                  </g>
                  <defs><clippath><rect width="16" height="16" fill="white"></rect></clippath></defs>
                </svg>
              </div>
              <span class="text-(--b-heading)">{{ $item['title'] }}</span>
            </li>
            @endforeach
            </ul>
        </div>
        <x-pb::button :pb="$pb" :button="$data['button']" class="pb-btn-secondary sm:shrink-0 group relative w-full sm:w-auto h-12 flex sm:inline-flex items-center justify-center px-5 font-bold border shadow-md"><x-slot:after><span class="transform group-hover:translate-x-1 transition duration-300"><svg width="20" height="20" viewbox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7.5 5L12.5 10L7.5 15" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path></svg></span></x-slot:after></x-pb::button>
      </div>
      <div class="w-full md:w-1/2 lg:w-7/12 px-4">
        <div>
          <div class="flex items-start max-w-xl mb-12">
            <div class="shrink-0 flex items-center justify-center w-8 h-8 mr-6 p-px rounded-full bg-linear-to-br from-(--b-accent) to-(--b-accent)">
              <div class="shrink-0 flex items-center justify-center w-8 h-8 p-px rounded-full bg-linear-to-br from-(--b-accent) to-(--b-accent)">
                <div class="flex items-center justify-center bg-(--b-accent) h-full w-full rounded-full">
                  <svg width="16" height="16" viewbox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M2 11.6V4.4C2 4.29391 2.04214 4.19217 2.11716 4.11716C2.19217 4.04214 2.29391 4 2.4 4H11.1193C11.2527 4 11.378 4.06667 11.4527 4.178L13.8527 7.778C13.8965 7.84373 13.9199 7.92098 13.9199 8C13.9199 8.07902 13.8965 8.15627 13.8527 8.222L11.4527 11.822C11.4161 11.8768 11.3665 11.9218 11.3083 11.9528C11.2502 11.9839 11.1853 12.0001 11.1193 12H2.4C2.34747 12 2.29546 11.9897 2.24693 11.9696C2.1984 11.9495 2.1543 11.92 2.11716 11.8828C2.08001 11.8457 2.05055 11.8016 2.03045 11.7531C2.01035 11.7045 2 11.6525 2 11.6Z" stroke="url(#paint0_linear_3018_20784)" stroke-width="1.5"></path>
                    <defs><lineargradient x1="1.81375" y1="1.5" x2="4.80178" y2="12.8327" gradientunits="userSpaceOnUse"><stop stop-color="#ACE348"><stop offset="1" stop-color="#25ACA0"></stop></stop></lineargradient></defs>
                  </svg>
                </div>
              </div>
            </div>
            <div>
              @if ($elements['note'] && filled($data['note']))
              <h5 class="text-lg font-semibold text-(--b-heading) mb-1">{{ $data['note'] }}</h5>
              @endif
              @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
              <p class="text-(--b-heading)">{{ $data['extra_text_2'] }}</p>
              @endif
            </div>
          </div>
          @if ($elements['image'])
          <div>
            @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'block w-full', 'placeholderClass' => 'block w-full aspect-[4/3]'])
          </div>
          @endif
        </div>
      </div>
    </div>
  </div>
</div>
