<div class="overflow-x-clip">
  <nav>
    <div class="flex h-12 py-3 px-6 items-center justify-between bg-(--b-heading)/10">
      <div class="w-auto">
        <x-pb::button :pb="$pb" :button="$data['button']" class="pb-link inline-flex items-center"><x-slot:before><svg width="16" height="16" viewbox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7.36665 9.96668L6.13331 11.2C5.87331 11.46 5.45998 11.46 5.19331 11.2067C5.11998 11.1333 5.04665 11.0667 4.97331 10.9933C4.28665 10.3 3.66665 9.57334 3.11331 8.81334C2.56665 8.05334 2.12665 7.29334 1.80665 6.54001C1.49331 5.78001 1.33331 5.05334 1.33331 4.36001C1.33331 3.90668 1.41331 3.47334 1.57331 3.07334C1.73331 2.66668 1.98665 2.29334 2.33998 1.96001C2.76665 1.54001 3.23331 1.33334 3.72665 1.33334C3.91331 1.33334 4.09998 1.37334 4.26665 1.45334C4.43998 1.53334 4.59331 1.65334 4.71331 1.82668L6.25998 4.00668C6.37998 4.17334 6.46665 4.32668 6.52665 4.47334C6.58665 4.61334 6.61998 4.75334 6.61998 4.88001C6.61998 5.04001 6.57331 5.20001 6.47998 5.35334C6.39331 5.50668 6.26665 5.66668 6.10665 5.82668L5.59998 6.35334C5.52665 6.42668 5.49331 6.51334 5.49331 6.62001C5.49331 6.67334 5.49998 6.72001 5.51331 6.77334C5.53331 6.82668 5.55331 6.86668 5.56665 6.90668C5.68665 7.12668 5.89331 7.41334 6.18665 7.76001C6.48665 8.10668 6.80665 8.46001 7.15331 8.81334C7.21998 8.88001 7.29331 8.94668 7.35998 9.01334C7.62665 9.27334 7.63331 9.70001 7.36665 9.96668Z" fill="currentColor"></path><path d="M14.6467 12.22C14.6467 12.4067 14.6134 12.6 14.5467 12.7867C14.5267 12.84 14.5067 12.8933 14.48 12.9467C14.3667 13.1867 14.22 13.4133 14.0267 13.6267C13.7 13.9867 13.34 14.2467 12.9334 14.4133C12.9267 14.4133 12.92 14.42 12.9134 14.42C12.52 14.58 12.0934 14.6667 11.6334 14.6667C10.9534 14.6667 10.2267 14.5067 9.46002 14.18C8.69336 13.8533 7.92669 13.4133 7.16669 12.86C6.90669 12.6667 6.64669 12.4733 6.40002 12.2667L8.58002 10.0867C8.76669 10.2267 8.93336 10.3333 9.07336 10.4067C9.10669 10.42 9.14669 10.44 9.19336 10.46C9.24669 10.48 9.30002 10.4867 9.36002 10.4867C9.47336 10.4867 9.56002 10.4467 9.63336 10.3733L10.14 9.87332C10.3067 9.70665 10.4667 9.57999 10.62 9.49999C10.7734 9.40665 10.9267 9.35999 11.0934 9.35999C11.22 9.35999 11.3534 9.38665 11.5 9.44665C11.6467 9.50665 11.8 9.59332 11.9667 9.70665L14.1734 11.2733C14.3467 11.3933 14.4667 11.5333 14.54 11.7C14.6067 11.8667 14.6467 12.0333 14.6467 12.22Z" fill="currentColor"></path></svg></x-slot:before></x-pb::button>
      </div>
      @if ($elements['items'] && filled($data['items']))
      <div class="hidden md:block w-auto">
        @foreach ($data['items'] as $item)
        <div class="inline-flex mr-4 items-center">
          <svg width="14" height="14" viewbox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M7.00004 0.333344C3.32671 0.333344 0.333374 3.32668 0.333374 7.00001C0.333374 10.6733 3.32671 13.6667 7.00004 13.6667C10.6734 13.6667 13.6667 10.6733 13.6667 7.00001C13.6667 3.32668 10.6734 0.333344 7.00004 0.333344ZM10.1867 5.46668L6.40671 9.24668C6.31337 9.34001 6.18671 9.39334 6.05337 9.39334C5.92004 9.39334 5.79337 9.34001 5.70004 9.24668L3.81337 7.36001C3.62004 7.16668 3.62004 6.84668 3.81337 6.65334C4.00671 6.46001 4.32671 6.46001 4.52004 6.65334L6.05337 8.18668L9.48004 4.76001C9.67337 4.56668 9.99337 4.56668 10.1867 4.76001C10.38 4.95334 10.38 5.26668 10.1867 5.46668Z" fill="currentColor"></path>
          </svg>
          <span class="text-sm ml-2 text-(--b-accent)">{{ $item['text'] }}</span>
        </div>
        @endforeach
        </div>
      @endif
    @include('page-builder.partials.nav-toggle', ['menu' => $elements['menu'] ? $data['menu'] : null, 'button' => $data['button'] ?? null, 'class' => 'lg:hidden'])
</div>
    <div class="flex h-20 py-3 px-6 items-center justify-between bg-(--b-heading) relative text-(--b-background)">
      @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
      <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-8 w-auto max-w-44 object-contain">
      @else
      <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
      @endif
      <div class="hidden lg:inline-flex items-center">
        <ul class="flex items-center">
          @if ($elements['secondary_button'])
          <li class="mr-6">
            <x-pb::button :pb="$pb" :button="$data['secondary_button']" class="pb-link relative group inline-flex items-center text-left text-(--b-background)"><x-slot:after><svg width="8" height="6" viewbox="0 0 8 6" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M3.99999 5.08071C3.91243 5.08081 3.82572 5.06361 3.74483 5.03009C3.66394 4.99657 3.59048 4.94739 3.52866 4.88538L0.700184 2.05728C0.575173 1.93227 0.504943 1.76272 0.504944 1.58593C0.504944 1.40913 0.575175 1.23958 0.700187 1.11457C0.825199 0.989561 0.99475 0.919331 1.17154 0.919331C1.34834 0.919332 1.51789 0.989563 1.6429 1.11457L3.99999 3.47132L6.35708 1.11455C6.48209 0.989543 6.65165 0.919312 6.82844 0.919312C7.00523 0.919311 7.17478 0.989541 7.29979 1.11455C7.42481 1.23956 7.49504 1.40911 7.49504 1.58591C7.49504 1.7627 7.42481 1.93225 7.2998 2.05726L4.47132 4.8854C4.4095 4.9474 4.33604 4.99658 4.25515 5.0301C4.17426 5.06361 4.08755 5.08082 3.99999 5.08071V5.08071Z" fill="currentColor"></path></svg></x-slot:after></x-pb::button>
          </li>
          @endif
          @if ($elements['link'])
          <li class="mr-6">
            <x-pb::button :pb="$pb" :button="$data['link']" class="pb-link relative group inline-flex items-center text-left text-(--b-background)"><x-slot:after><svg width="8" height="6" viewbox="0 0 8 6" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M3.99999 5.08071C3.91243 5.08081 3.82572 5.06361 3.74483 5.03009C3.66394 4.99657 3.59048 4.94739 3.52866 4.88538L0.700184 2.05728C0.575173 1.93227 0.504943 1.76272 0.504944 1.58593C0.504944 1.40913 0.575175 1.23958 0.700187 1.11457C0.825199 0.989561 0.99475 0.919331 1.17154 0.919331C1.34834 0.919332 1.51789 0.989563 1.6429 1.11457L3.99999 3.47132L6.35708 1.11455C6.48209 0.989543 6.65165 0.919312 6.82844 0.919312C7.00523 0.919311 7.17478 0.989541 7.29979 1.11455C7.42481 1.23956 7.49504 1.40911 7.49504 1.58591C7.49504 1.7627 7.42481 1.93225 7.2998 2.05726L4.47132 4.8854C4.4095 4.9474 4.33604 4.99658 4.25515 5.0301C4.17426 5.06361 4.08755 5.08082 3.99999 5.08071V5.08071Z" fill="currentColor"></path></svg></x-slot:after></x-pb::button>
          </li>
          @endif
          @if ($elements['link_2'])
          <li class="mr-6">@include('page-builder.partials.button', ['button' => $data['link_2'], 'class' => 'pb-link inline-block text-(--b-background)'])</li>
          @endif
          @if ($elements['link_3'])
          <li>@include('page-builder.partials.button', ['button' => $data['link_3'], 'class' => 'pb-link inline-block text-(--b-background)'])</li>
          @endif
        </ul>
      </div>
      @if ($elements['menu'])
      <div class="hidden lg:block w-auto">
        @foreach ($pb->menu($data['menu']) as $link)
        @continue (! $link['show_desktop'])
        <a href="{{ $link['href'] ?? '#' }}" class="pb-nav-link inline-flex mr-8 items-center text-(--b-background)" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a>
        @endforeach
        </div>
      @endif
      </div>
  </nav>
</div>
