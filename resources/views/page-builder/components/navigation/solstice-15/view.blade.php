<div class="overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex items-center justify-between">
      <div class="flex items-center gap-6">
        <div class="pr-6 border-r-2 border-transparent lg:border-(--b-accent)">
          <span>
            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewbox="0 0 32 32" fill="none">
              <rect width="32" height="32" rx="8" fill="white"></rect>
              <path fill-rule="evenodd" clip-rule="evenodd" d="M28 14L28 9C28 8.44772 27.5523 8 27 8L24 8C23.4477 8 23 8.44772 23 9L23 13C23 16.3137 20.3137 19 17 19L13 19C12.4477 19 12 19.4477 12 20L12 23C12 23.5523 12.4477 24 13 24L18 24C23.5228 24 28 19.5228 28 14Z" fill="currentColor"></path>
              <path fill-rule="evenodd" clip-rule="evenodd" d="M4 18L4 23C4 23.5523 4.44772 24 5 24L8 24C8.55228 24 9 23.5523 9 23L9 19C9 15.6863 11.6863 13 15 13L19 13C19.5523 13 20 12.5523 20 12L20 9C20 8.44771 19.5523 8 19 8L14 8C8.47715 8 4 12.4772 4 18Z" fill="currentColor"></path>
            </svg>
          </span>
        </div>
        <ul class="hidden lg:flex items-center gap-8">
          <li>
            <x-pb::button :pb="$pb" :button="$data['button']" class="flex items-center flex-wrap gap-2 group"><x-slot:after><div class="text-(--b-heading) transition duration-200"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewbox="0 0 16 16" fill="none"><path d="M13 5.5L8 10.5L3 5.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path></svg></div></x-slot:after></x-pb::button>
          </li>
          @if ($elements['secondary_button'])
          <li class="text-(--b-heading) transition duration-200">@include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => ''])</li>
          @endif
          @if ($elements['link'])
          <li class="text-(--b-heading) transition duration-200">@include('page-builder.partials.button', ['button' => $data['link'], 'class' => ''])</li>
          @endif
          @if ($elements['link_2'])
          <li>
            <x-pb::button :pb="$pb" :button="$data['link_2']" class="flex items-center flex-wrap gap-2 group"><x-slot:after><div class="text-(--b-heading) transition duration-200"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewbox="0 0 16 16" fill="none"><path d="M13 5.5L8 10.5L3 5.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path></svg></div></x-slot:after></x-pb::button>
          </li>
          @endif
        </ul>
      </div>
      @if ($elements['link_3'])
      @include('page-builder.partials.button', ['button' => $data['link_3'], 'class' => 'pb-btn-secondary hidden lg:inline-block py-3 px-5 border shadow-sm text-sm font-semibold'])
      @endif
      <div class="lg:hidden">
        <span>
          <svg class="navbar-burger text-(--b-accent)" width="51" height="51" viewbox="0 0 56 56" fill="none" xmlns="http://www.w3.org/2000/svg">
            <rect width="56" height="56" rx="28" fill="currentColor"></rect>
            <path d="M37 32H19M37 24H19" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
          </svg>
        </span>
      </div>
    </div>
  </div>
</div>
