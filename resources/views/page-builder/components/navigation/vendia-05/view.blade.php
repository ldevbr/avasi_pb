<div class="overflow-x-clip">
  <div class="relative px-6 lg:px-16">
    <nav class="relative py-7 bg-(--b-heading) text-(--b-background)">
      <div class="flex justify-between items-center">
        @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
        <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-6">
        @else
        <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
        @endif
        <div class="lg:hidden">
          @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'flex items-center p-3 text-(--b-background) hover:text-(--b-accent)'])
        </div>
        <ul class="hidden absolute top-1/2 left-1/2 transform -translate-y-1/2 -translate-x-1/2 lg:flex lg:w-auto lg:space-x-12">
          @if ($elements['secondary_button'])
          <li>
            <x-pb::button :pb="$pb" :button="$data['secondary_button']" class="pb-btn inline-flex items-center font-bold text-transparent bg-clip-text"><x-slot:after><span class="block transform rotate-180"><svg width="10" height="6" viewbox="0 0 10 6" fill="none" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" clip-rule="evenodd" d="M0.760632 5.43635C1.11188 5.78782 1.68138 5.78782 2.03263 5.43635L4.99438 2.47274L7.95614 5.43635C8.30739 5.78782 8.87688 5.78782 9.22813 5.43635C9.57938 5.08488 9.57938 4.51503 9.22813 4.16355L5.63038 0.563555C5.27913 0.212083 4.70964 0.212083 4.35838 0.563555L0.760632 4.16355C0.409379 4.51503 0.409379 5.08488 0.760632 5.43635Z" fill="currentColor"></path></svg></span></x-slot:after></x-pb::button>
          </li>
          @endif
          @if ($elements['link'])
          <li>@include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'inline-block text-(--b-background) hover:text-(--b-accent) font-medium'])</li>
          @endif
          @if ($elements['link_2'])
          <li>@include('page-builder.partials.button', ['button' => $data['link_2'], 'class' => 'inline-block text-(--b-background) hover:text-(--b-accent) font-medium'])</li>
          @endif
          @if ($elements['link_3'])
          <li>@include('page-builder.partials.button', ['button' => $data['link_3'], 'class' => 'inline-block text-(--b-background) hover:text-(--b-accent) font-medium'])</li>
          @endif
        </ul>
        @if ($elements['link_4'])
        <div class="hidden lg:block">@include('page-builder.partials.button', ['button' => $data['link_4'], 'class' => 'pb-btn-secondary inline-block px-5 py-3 text-center font-bold border-2'])</div>
        @endif
      </div>
    </nav>
    <div class="hidden absolute top-0 left-0 right-0 mt-24 pb-14 px-6 lg:px-16 bg-(--b-heading) z-50 text-(--b-background)">
      <div class="flex flex-wrap -mx-4 pt-10 border-t border-(--b-background)/20">
        <div class="w-2/6 px-4">
          <div>
            @if ($elements['note'] && filled($data['note']))
            <span class="block font-medium text-(--b-background) mb-8">{{ $data['note'] }}</span>
            @endif
            <ul>
              @if ($elements['link_5'])
              <li class="mb-4">@include('page-builder.partials.button', ['button' => $data['link_5'], 'class' => 'pb-btn inline-block font-bold text-transparent bg-clip-text'])</li>
              @endif
              @if ($elements['link_6'])
              <li class="mb-4">@include('page-builder.partials.button', ['button' => $data['link_6'], 'class' => 'inline-block font-medium text-(--b-background) hover:text-(--b-accent)'])</li>
              @endif
              @if ($elements['link_7'])
              <li class="mb-4">@include('page-builder.partials.button', ['button' => $data['link_7'], 'class' => 'inline-block font-medium text-(--b-background) hover:text-(--b-accent)'])</li>
              @endif
              @if ($elements['link_8'])
              <li>@include('page-builder.partials.button', ['button' => $data['link_8'], 'class' => 'inline-block font-medium text-(--b-background) hover:text-(--b-accent)'])</li>
              @endif
            </ul>
          </div>
        </div>
        @if ($elements['menu'])
        <div class="w-4/6 px-4">
          <div class="flex flex-wrap -mb-6 -mx-4">
            @foreach ($pb->menu($data['menu']) as $link)
            @continue (! $link['show_desktop'])
            <div class="lg:w-1/2 2xl:w-1/4 px-4 mb-6">
              <a href="{{ $link['href'] ?? '#' }}" class="block" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a>
            </div>
            @endforeach
            </div>
        </div>
        @endif
      </div>
    </div>
  </div>
</div>
