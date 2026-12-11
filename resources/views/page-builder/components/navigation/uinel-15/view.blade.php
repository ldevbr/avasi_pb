<div class="overflow-x-clip">
  @if ($elements['subtitle'] && filled($data['subtitle']))
  <div class="py-1 text-center text-sm bg-(--b-background) border-b border-(--b-text)/20">
    <p class="font-medium text-(--b-text) leading-10">{{ $data['subtitle'] }}</p>
  </div>
  @endif
  <div class="bg-(--b-accent)">
    <div class="px-6 md:px-12 py-6">
      <nav class="flex justify-between">
        <div class="flex w-full items-center">
          @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
          <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-12">
          @else
          <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
          @endif
          <ul class="hidden xl:flex px-4 ml-20 2xl:ml-40 mr-auto">
            <li class="mr-16">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'font-medium text-(--b-background) hover:text-(--b-background)'])</li>
            <li class="relative mr-16">
              @if ($elements['secondary_button'])
              <x-pb::button :pb="$pb" :button="$data['secondary_button']" class="flex items-center font-medium text-(--b-background) hover:text-(--b-background)"><x-slot:after><svg width="8" height="5" viewbox="0 0 8 5" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M6.97291 0.193232C7.20854 -0.0644107 7.58938 -0.0644107 7.82328 0.193232C8.05804 0.450875 8.05978 0.867141 7.82328 1.12478L4.42529 4.80677C4.19053 5.06441 3.81056 5.06441 3.57406 4.80677L0.176073 1.12478C-0.0586909 0.868102 -0.0586909 0.450875 0.176073 0.193232C0.411706 -0.0644107 0.792544 -0.0644107 1.02644 0.193232L4.00098 3.21284L6.97291 0.193232Z" fill="currentColor"></path></svg></x-slot:after></x-pb::button>
              @endif
              <div class="product-menu hidden absolute top-0 left-0 mt-24 -ml-64 pl-24 pr-16 pt-16 pb-24 bg-(--b-background) rounded-lg z-50">
                <div class="flex flex-wrap min-w-max -mx-4 lg:-mx-10">
                  <div class="w-full md:w-1/2 lg:w-1/4 px-4 lg:px-10">
                    <div>
                      @if ($elements['note'] && filled($data['note']))
                      <h3 class="mb-4 text-xl font-heading font-medium text-(--b-heading)">{{ $data['note'] }}</h3>
                      @endif
                      @if ($elements['menu'])
                      <ul class="w-full">
                        @foreach ($pb->menu($data['menu']) as $link)
                        @continue (! $link['show_desktop'])
                        <li class="mb-4"><a href="{{ $link['href'] ?? '#' }}" class="text-(--b-text) hover:text-(--b-text)" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a></li>
                        @endforeach
                        </ul>
                      @endif
                    </div>
                    <div class="w-40 mt-5 mb-7 border-b border-(--b-text)/20"></div>
                    <div class="w-full">
                      @if ($elements['extra_text'] && filled($data['extra_text']))
                      <h3 class="mb-4 text-xl font-heading font-medium text-(--b-heading)">{{ $data['extra_text'] }}</h3>
                      @endif
                      <ul class="w-full">
                        @if ($elements['link'])
                        <li class="mb-4">@include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'text-(--b-text) hover:text-(--b-text)'])</li>
                        @endif
                        @if ($elements['link_2'])
                        <li class="mb-4">@include('page-builder.partials.button', ['button' => $data['link_2'], 'class' => 'text-(--b-text) hover:text-(--b-text)'])</li>
                        @endif
                        @if ($elements['link_3'])
                        <li class="mb-4">@include('page-builder.partials.button', ['button' => $data['link_3'], 'class' => 'text-(--b-text) hover:text-(--b-text)'])</li>
                        @endif
                        @if ($elements['link_4'])
                        <li>@include('page-builder.partials.button', ['button' => $data['link_4'], 'class' => 'text-(--b-text) hover:text-(--b-text)'])</li>
                        @endif
                      </ul>
                    </div>
                    <div class="w-40 mt-5 border-b border-(--b-text)/20"></div>
                  </div>
                  <div class="w-full md:w-1/2 lg:w-1/4 px-4 lg:px-10">
                    @if ($elements['items'] && filled($data['items']))
                    @foreach ($data['items'] as $item)
                    <h3 class="mb-4 text-xl font-heading font-medium text-(--b-heading)">{{ $item['text'] }}</h3>
                    @endforeach
                    @endif
                    <ul>
                      @if ($elements['link_5'])
                      <li class="mb-4">@include('page-builder.partials.button', ['button' => $data['link_5'], 'class' => 'text-(--b-text) hover:text-(--b-text)'])</li>
                      @endif
                      @if ($elements['link_6'])
                      <li class="mb-4">@include('page-builder.partials.button', ['button' => $data['link_6'], 'class' => 'text-(--b-text) hover:text-(--b-text)'])</li>
                      @endif
                      @if ($elements['link_7'])
                      <li class="mb-4">@include('page-builder.partials.button', ['button' => $data['link_7'], 'class' => 'text-(--b-text) hover:text-(--b-text)'])</li>
                      @endif
                      @if ($elements['link_8'])
                      <li class="mb-4">@include('page-builder.partials.button', ['button' => $data['link_8'], 'class' => 'text-(--b-text) hover:text-(--b-text)'])</li>
                      @endif
                      @if ($elements['link_9'])
                      <li class="mb-4">@include('page-builder.partials.button', ['button' => $data['link_9'], 'class' => 'text-(--b-text) hover:text-(--b-text)'])</li>
                      @endif
                      @if ($elements['link_10'])
                      <li class="mb-4">@include('page-builder.partials.button', ['button' => $data['link_10'], 'class' => 'text-(--b-text) hover:text-(--b-text)'])</li>
                      @endif
                      @if ($elements['link_11'])
                      <li class="mb-4">@include('page-builder.partials.button', ['button' => $data['link_11'], 'class' => 'text-(--b-text) hover:text-(--b-text)'])</li>
                      @endif
                      @if ($elements['link_12'])
                      <li class="mb-4">@include('page-builder.partials.button', ['button' => $data['link_12'], 'class' => 'text-(--b-text) hover:text-(--b-text)'])</li>
                      @endif
                      @if ($elements['link_13'])
                      <li>@include('page-builder.partials.button', ['button' => $data['link_13'], 'class' => 'text-(--b-text) hover:text-(--b-text)'])</li>
                      @endif
                    </ul>
                    <div class="w-40 mt-5 mb-7 border-b border-(--b-text)/20"></div>
                    <ul>
                      @if ($elements['link_14'])
                      <li class="mb-4">@include('page-builder.partials.button', ['button' => $data['link_14'], 'class' => 'text-(--b-text) hover:text-(--b-text)'])</li>
                      @endif
                      @if ($elements['link_15'])
                      <li class="mb-4">@include('page-builder.partials.button', ['button' => $data['link_15'], 'class' => 'text-(--b-text) hover:text-(--b-text)'])</li>
                      @endif
                      @if ($elements['link_16'])
                      <li class="mb-4">@include('page-builder.partials.button', ['button' => $data['link_16'], 'class' => 'text-(--b-text) hover:text-(--b-text)'])</li>
                      @endif
                    </ul>
                    <div class="w-40 mt-5 border-b border-(--b-text)/20"></div>
                  </div>
                  <div class="w-full md:w-1/2 lg:w-1/4 px-4 lg:px-10">
                    @if ($elements['items_2'] && filled($data['items_2']))
                    @foreach ($data['items_2'] as $item)
                    <h3 class="mb-4 text-xl font-heading font-medium text-(--b-heading)">{{ $item['text'] }}</h3>
                    @endforeach
                    @endif
                    <ul>
                      @if ($elements['link_17'])
                      <li class="mb-4">@include('page-builder.partials.button', ['button' => $data['link_17'], 'class' => 'text-(--b-text) hover:text-(--b-text)'])</li>
                      @endif
                      @if ($elements['link_18'])
                      <li>@include('page-builder.partials.button', ['button' => $data['link_18'], 'class' => 'text-(--b-text) hover:text-(--b-text)'])</li>
                      @endif
                    </ul>
                    <div class="w-40 mt-5 mb-7 border-b border-(--b-text)/20"></div>
                    <ul>
                      @if ($elements['link_19'])
                      <li class="mb-4">@include('page-builder.partials.button', ['button' => $data['link_19'], 'class' => 'text-(--b-text) hover:text-(--b-text)'])</li>
                      @endif
                      @if ($elements['link_20'])
                      <li class="mb-4">@include('page-builder.partials.button', ['button' => $data['link_20'], 'class' => 'text-(--b-text) hover:text-(--b-text)'])</li>
                      @endif
                      @if ($elements['link_21'])
                      <li class="mb-4">@include('page-builder.partials.button', ['button' => $data['link_21'], 'class' => 'text-(--b-text) hover:text-(--b-text)'])</li>
                      @endif
                      @if ($elements['link_22'])
                      <li class="mb-4">@include('page-builder.partials.button', ['button' => $data['link_22'], 'class' => 'text-(--b-text) hover:text-(--b-text)'])</li>
                      @endif
                      @if ($elements['link_23'])
                      <li class="mb-4">@include('page-builder.partials.button', ['button' => $data['link_23'], 'class' => 'text-(--b-text) hover:text-(--b-text)'])</li>
                      @endif
                      @if ($elements['link_24'])
                      <li class="mb-4">@include('page-builder.partials.button', ['button' => $data['link_24'], 'class' => 'text-(--b-text) hover:text-(--b-text)'])</li>
                      @endif
                      @if ($elements['link_25'])
                      <li class="mb-4">@include('page-builder.partials.button', ['button' => $data['link_25'], 'class' => 'text-(--b-text) hover:text-(--b-text)'])</li>
                      @endif
                      @if ($elements['link_26'])
                      <li class="mb-4">@include('page-builder.partials.button', ['button' => $data['link_26'], 'class' => 'text-(--b-text) hover:text-(--b-text)'])</li>
                      @endif
                      @if ($elements['link_27'])
                      <li>@include('page-builder.partials.button', ['button' => $data['link_27'], 'class' => 'text-(--b-text) hover:text-(--b-text)'])</li>
                      @endif
                    </ul>
                    <div class="w-40 mt-5 border-b border-(--b-text)/20"></div>
                  </div>
                  <div class="w-full md:w-1/2 lg:w-1/4 px-4 lg:px-10">
                    @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
                    <div class="relative flex items-end h-96 w-full rounded-lg bg-cover bg-no-repeat">
                      @if ($elements['background'] && ($backgroundUrl = $pb->image($data['background'])))
                      <img src="{{ $backgroundUrl }}" alt="" class="absolute inset-0 size-full object-cover" aria-hidden="true">
                      <div class="absolute inset-0 bg-(--b-background)/70" aria-hidden="true"></div>
                      @endif
                      <div class="mx-2 mb-5 px-2 py-4 bg-(--b-background) rounded-lg relative">
                        <h4 class="text-xl font-heading font-medium leading-tight text-(--b-heading)">{{ $data['extra_text_2'] }}</h4>
                      </div>
                    </div>
                    @endif
                    <div class="w-40 my-8 border-b border-(--b-text)/20"></div>
                    @if ($elements['link_28'])
                    @include('page-builder.partials.button', ['button' => $data['link_28'], 'class' => 'pb-btn block py-5 px-2 font-heading font-medium tracking-tighter text-xl text-center'])
                    @endif
                  </div>
                </div>
              </div>
            </li>
            @if ($elements['link_29'])
            <li>@include('page-builder.partials.button', ['button' => $data['link_29'], 'class' => 'font-medium text-(--b-background) hover:text-(--b-background)'])</li>
            @endif
          </ul>
          <div class="relative hidden xl:block">
            <span class="text-(--b-button-text) hover:text-(--b-button-text)">
              <svg width="21" height="22" viewbox="0 0 21 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M1.27911 20.133L6.23926 14.6152" stroke="currentColor" stroke-width="2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                <path d="M12.0049 15C15.8709 15 19.0049 11.866 19.0049 8C19.0049 4.13401 15.8709 1 12.0049 1C8.13889 1 5.00488 4.13401 5.00488 8C5.00488 11.866 8.13889 15 12.0049 15Z" stroke="currentColor" stroke-width="2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
              </svg>
            </span>
          </div>
          <div class="hidden md:block shrink-0 w-px h-12 bg-(--b-accent) opacity-40 mx-12"></div>
          <div class="hidden xl:flex items-center">
            <span class="inline-block mr-10 text-(--b-button-text) hover:text-(--b-button-text)">
              <svg width="23" height="21" viewbox="0 0 23 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M11.4998 20.2059L2.70115 10.925C1.92859 10.1441 1.41864 9.13717 1.24355 8.04689C1.06847 6.95661 1.23713 5.83827 1.72563 4.8503V4.8503C2.09464 4.10439 2.63366 3.45781 3.29828 2.96383C3.9629 2.46985 4.73408 2.14261 5.5483 2.00908C6.36252 1.87555 7.19647 1.93955 7.98144 2.1958C8.7664 2.45205 9.47991 2.89322 10.0632 3.48296L11.4998 4.93554L12.9364 3.48296C13.5197 2.89322 14.2332 2.45205 15.0182 2.1958C15.8031 1.93955 16.6371 1.87555 17.4513 2.00908C18.2655 2.14261 19.0367 2.46985 19.7013 2.96383C20.3659 3.45781 20.905 4.10439 21.274 4.8503V4.8503C21.7625 5.83827 21.9311 6.95661 21.756 8.04689C21.581 9.13717 21.071 10.1441 20.2984 10.925L11.4998 20.2059Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
              </svg>
            </span>
            <span class="relative inline-block text-(--b-button-text) hover:text-(--b-button-text)">
              @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
              <div class="absolute bottom-0 right-0 flex items-center justify-center -mb-4 -mr-4 w-6 h-6 text-sm text-(--b-button-text) bg-(--b-accent) rounded-full">{{ $data['extra_text_3'] }}</div>
              @endif
              <svg width="21" height="23" viewbox="0 0 21 23" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M18.1159 8.72414H2.50427C1.99709 8.72414 1.58594 9.12657 1.58594 9.62299V21.308C1.58594 21.8045 1.99709 22.2069 2.50427 22.2069H18.1159C18.6231 22.2069 19.0342 21.8045 19.0342 21.308V9.62299C19.0342 9.12657 18.6231 8.72414 18.1159 8.72414Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                <path d="M6.34473 6.34483V4.9569C6.34473 3.85259 6.76252 2.79352 7.5062 2.01265C8.24988 1.23179 9.25852 0.793106 10.3102 0.793106C11.362 0.793106 12.3706 1.23179 13.1143 2.01265C13.858 2.79352 14.2758 3.85259 14.2758 4.9569V6.34483" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
              </svg>
            </span>
            <div class="hidden md:block shrink-0 w-px h-12 bg-(--b-accent) opacity-40 ml-10 mr-8"></div>
            @if ($elements['link_30'])
            <x-pb::button :pb="$pb" :button="$data['link_30']" class="flex items-center text-(--b-background) hover:text-(--b-background)"><x-slot:after><svg class="ml-4" width="8" height="5" viewbox="0 0 8 5" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M6.97291 0.193232C7.20854 -0.0644107 7.58938 -0.0644107 7.82328 0.193232C8.05804 0.450875 8.05978 0.867141 7.82328 1.12478L4.42529 4.80677C4.19053 5.06441 3.81056 5.06441 3.57406 4.80677L0.176073 1.12478C-0.0586909 0.868102 -0.0586909 0.450875 0.176073 0.193232C0.411706 -0.0644107 0.792544 -0.0644107 1.02644 0.193232L4.00098 3.21284L6.97291 0.193232Z" fill="currentColor"></path></svg></x-slot:after></x-pb::button>
            @endif
          </div>
        </div>
      </nav>
    </div>
  </div>
</div>
