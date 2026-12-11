<div class="px-4 lg:px-10 overflow-x-clip">
  <div class="container px-4 mx-auto">
    <nav class="relative">
      <div class="flex justify-between items-center">
        <span class="text-(--b-accent)">
          <svg width="24" height="24" viewbox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M22.7973 21.0328L17.4361 15.4697C19.7112 11.9316 19.2607 7.2297 16.3549 4.22699C14.7105 2.55107 12.548 1.62 10.2278 1.62C7.90764 1.62 5.74515 2.55107 4.12329 4.22699C0.766928 7.71851 0.766928 13.3748 4.12329 16.843C7.02913 19.8457 11.5794 20.3112 15.0033 17.9836L20.387 23.5467C20.6348 23.8028 21.0628 23.8028 21.3106 23.5467L22.7973 22.0104C23.0676 21.7311 23.0676 21.2889 22.7973 21.0328ZM14.3726 14.8179C12.0975 17.1689 8.38069 17.1689 6.08304 14.8179C3.80793 12.467 3.80793 8.6263 6.08304 6.25207C8.35816 3.90112 12.0749 3.90112 14.3726 6.25207C16.6477 8.6263 16.6477 12.467 14.3726 14.8179Z" fill="currentColor"></path>
          </svg>
        </span>
        @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
        <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-7">
        @else
        <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
        @endif
        <div>
        </div>
      </div>
    </nav>
  </div>
  <div class="max-w-sm">
    <nav class="relative flex flex-col py-8 w-full h-full bg-(--b-background) border-r overflow-y-auto">
      @if ($elements['image'])
      <div class="flex items-center mb-16 pr-6">
        <span class="ml-16 mr-auto text-xl text-(--b-accent) font-semibold leading-none">
          @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'h-7', 'placeholderClass' => 'h-7 w-full'])
        </span>
      </div>
      @endif
      @if ($elements['menu'])
      <div>
        <ul>
          @foreach ($pb->menu($data['menu']) as $link)
          @continue (! $link['show_desktop'])
          <li class="mb-1"><a href="{{ $link['href'] ?? '#' }}" class="block pl-16 py-5 font-semibold text-(--b-accent) hover:bg-(--b-accent)/10 rounded-sm" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a></li>
          @endforeach
          </ul>
      </div>
      @endif
      <div class="mt-auto px-10">
        <div class="pt-6">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'block mb-2 py-4 text-center text-(--b-accent) font-semibold'])
          @if ($elements['secondary_button'])
          @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary block py-4 text-center leading-normal uppercase border-2 font-semibold'])
          @endif
        </div>
        @if ($elements['copyright'] && filled($data['copyright']))
        <p class="mt-6 mb-4 text-sm text-center text-(--b-accent)">
          <span>{{ $data['copyright'] }}</span>
        </p>
        @endif
      </div>
    </nav>
  </div>
</div>
