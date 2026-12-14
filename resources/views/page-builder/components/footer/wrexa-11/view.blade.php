<div class="overflow-x-clip">
  <div class="pt-10 pb-16 bg-(--b-background)">
    <div class="pb-container">
      <div class="flex flex-wrap items-start xl:items-center justify-center">
        <div class="w-1/2 xl:w-auto flex flex-wrap items-center justify-center xl:-mb-6">
          @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-link inline-block w-full lg:w-auto mb-6 mr-14'])
          @if ($elements['secondary_button'])
          @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-link inline-block w-full lg:w-auto mb-6 mr-14'])
          @endif
          @if ($elements['link'])
          @include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'pb-link inline-block w-full lg:w-auto mb-6 mr-14'])
          @endif
          <div class="w-full lg:w-auto md:mr-64 mb-6">
            <div class="inline-block text-sm text-(--b-heading) hover:text-(--b-heading) w-full sm:w-auto relative">
              @if ($elements['note'] && filled($data['note']))
              <span>{{ $data['note'] }}</span>
              @endif
              @if ($elements['extra_text'] && filled($data['extra_text']))
              <div class="pb-card absolute top-0 left-0 ml-18 -mt-1 min-w-max py-1 px-3 text-(--b-button-text) bg-(--b-accent)">{{ $data['extra_text'] }}</div>
              @endif
            </div>
          </div>
        </div>
        @if ($elements['menu'])
        <div class="w-1/2 xl:w-auto flex flex-wrap items-center justify-center -mb-6">@foreach ($pb->menu($data['menu']) as $link)
<a href="{{ $link['href'] ?? '#' }}" class="text-sm inline-block w-full lg:w-auto text-(--b-heading) hover:text-(--b-heading) mb-6 mr-14" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a>
@endforeach</div>
        @endif
      </div>
      @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
      <h2 class="text-center text-(--b-heading) mt-20 mb-8">{{ $data['extra_text_2'] }}</h2>
      @endif
      <div class="text-center mb-16">
        @if ($elements['link_2'])
        @include('page-builder.partials.button', ['button' => $data['link_2'], 'class' => 'pb-btn-secondary w-full sm:w-auto mb-4 sm:mb-0 mr-3'])
        @endif
        @if ($elements['link_3'])
        @include('page-builder.partials.button', ['button' => $data['link_3'], 'class' => 'pb-btn-secondary w-full sm:w-auto mb-4 sm:mb-0 mr-3'])
        @endif
        @if ($elements['link_4'])
        @include('page-builder.partials.button', ['button' => $data['link_4'], 'class' => 'pb-btn w-full sm:w-auto'])
        @endif
      </div>
      <div class="text-center">
        @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
        <span class="text-(--b-text)">{{ $data['extra_text_3'] }}</span>
        @endif
        @if ($elements['link_5'])
        <x-pb::button :pb="$pb" :button="$data['link_5']" class="pb-link ml-4 inline-flex items-center"><x-slot:after><svg width="14" height="11" viewbox="0 0 14 11" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7.89471 0L6.81484 0.972812L11.0771 4.8125L0 4.8125L0 6.1875L11.0771 6.1875L6.81484 10.0272L7.89471 11L14 5.5L7.89471 0Z" fill="currentColor"></path></svg></x-slot:after></x-pb::button>
        @endif
      </div>
    </div>
  </div>
  <div class="py-12 text-center bg-(--b-surface)">
    <div class="pb-container">
      <div class="sm:flex items-center justify-center mb-5">
        @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
        <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-10 w-auto max-w-44 object-contain">
        @else
        <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
        @endif
        @if ($elements['copyright'] && filled($data['copyright']))
        <span class="text-sm block text-(--b-heading)">{{ $data['copyright'] }}</span>
        @endif
      </div>
      @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
      <p class="text-sm max-w-3xl mx-auto text-(--b-text)">{{ $data['extra_text_4'] }}</p>
      @endif
    </div>
  </div>
</div>
