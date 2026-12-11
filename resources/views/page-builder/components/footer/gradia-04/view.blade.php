<div class="overflow-hidden overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="flex flex-wrap lg:items-center -m-6">
      <div class="w-full md:w-auto p-6">@if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
<img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-8 w-auto">
@else
<span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
@endif</div>
      @if ($elements['menu'])
      <div class="w-full md:w-1/2 p-6">
        <ul class="flex flex-wrap -m-5">
          @foreach ($pb->menu($data['menu']) as $link)
          <li class="p-5"><a href="{{ $link['href'] ?? '#' }}" class="font-heading text-base text-(--b-heading) hover:text-(--b-heading)" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a></li>
          @endforeach
          </ul>
      </div>
      @endif
      <div class="w-auto md:ml-auto p-6">
        <div class="flex flex-wrap items-center -m-1.5">
          <div class="w-auto p-1.5">
            <svg width="20" height="20" viewbox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M2.5 6.66669L9.0755 11.0504C9.63533 11.4236 10.3647 11.4236 10.9245 11.0504L17.5 6.66669M4.16667 15.8334H15.8333C16.7538 15.8334 17.5 15.0872 17.5 14.1667V5.83335C17.5 4.91288 16.7538 4.16669 15.8333 4.16669H4.16667C3.24619 4.16669 2.5 4.91288 2.5 5.83335V14.1667C2.5 15.0872 3.24619 15.8334 4.16667 15.8334Z" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
          </div>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <div class="w-auto p-1.5">
            <h3 class="font-heading font-medium text-base text-(--b-heading)">{{ $data['subtitle'] }}</h3>
          </div>
          @endif
        </div>
      </div>
    </div>
    <div class="py-9">
      <div class="border-b border-(--b-text)/20"></div>
    </div>
    <div class="flex flex-wrap items-center justify-between -m-6">
      @if ($elements['copyright'] && filled($data['copyright']))
      <div class="w-auto p-6">
        <p class="text-sm text-(--b-text)">{{ $data['copyright'] }}</p>
      </div>
      @endif
      @if ($elements['menu_2'])
      <div class="w-auto p-6">
        <div class="flex flex-wrap -m-6">
          @foreach ($pb->menu($data['menu_2']) as $link)
          <div class="w-auto p-6"><a href="{{ $link['href'] ?? '#' }}" class="text-(--b-text) hover:text-(--b-text) text-sm" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a></div>
          @endforeach
          </div>
      </div>
      @endif
    </div>
  </div>
</div>
