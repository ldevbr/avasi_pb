<div class="relative overflow-hidden overflow-x-clip">
  <div class="relative z-10 container px-4 mx-auto">
    <div class="flex flex-wrap -m-8">
      <div class="w-full md:w-1/2 p-8">
        <div class="lg:max-w-sm">
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <h2 class="mb-16 text-6xl md:text-7xl text-(--b-heading) font-bold tracking-px-n leading-tight">{{ $data['subtitle'] }}</h2>
          @endif
          <div class="md:inline-block">
            @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary py-4 px-6 w-full font-semibold shadow-2xl ease-in-out'])
          </div>
        </div>
      </div>
      <div class="w-full md:w-1/2 p-8">
        <div class="flex flex-wrap -m-8 mb-10">
          @if ($elements['menu'])
          <div class="w-full sm:w-1/3 p-8">
            <ul>
              @foreach ($pb->menu($data['menu']) as $link)
              <li class="mb-3.5"><a href="{{ $link['href'] ?? '#' }}" class="text-(--b-heading) hover:text-(--b-heading) font-medium leading-relaxed" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a></li>
              @endforeach
              </ul>
          </div>
          @endif
          @if ($elements['menu_2'])
          <div class="w-full sm:w-1/3 p-8">
            <ul>
              @foreach ($pb->menu($data['menu_2']) as $link)
              <li class="mb-3.5"><a href="{{ $link['href'] ?? '#' }}" class="text-(--b-heading) hover:text-(--b-heading) font-medium leading-relaxed" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a></li>
              @endforeach
              </ul>
          </div>
          @endif
          @if ($elements['menu_3'])
          <div class="w-full sm:w-1/3 p-8">
            <ul>
              @foreach ($pb->menu($data['menu_3']) as $link)
              <li class="mb-3.5"><a href="{{ $link['href'] ?? '#' }}" class="text-(--b-heading) hover:text-(--b-heading) font-medium leading-relaxed" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a></li>
              @endforeach
              </ul>
          </div>
          @endif
        </div>
        @if ($elements['copyright'] && filled($data['copyright']))
        <p class="text-sm text-(--b-heading)/50 font-medium leading-relaxed">{{ $data['copyright'] }}</p>
        @endif
      </div>
    </div>
  </div>
</div>
