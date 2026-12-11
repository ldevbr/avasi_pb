<div class="overflow-x-clip">
  <div class="pt-10 pb-16 bg-(--b-heading) text-(--b-background)">
    <div class="container px-4 mx-auto">
      <div class="flex flex-wrap items-start xl:items-center justify-center">
        <div class="w-1/2 xl:w-auto flex flex-wrap items-center justify-center xl:-mb-6">
          @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'inline-block w-full lg:w-auto text-sm text-(--b-background) hover:text-(--b-background) mb-6 mr-14'])
          @if ($elements['secondary_button'])
          @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'inline-block w-full lg:w-auto text-sm text-(--b-background) hover:text-(--b-background) mb-6 mr-14'])
          @endif
          @if ($elements['link'])
          @include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'inline-block w-full lg:w-auto text-sm text-(--b-background) hover:text-(--b-background) mb-6 mr-14'])
          @endif
          <div class="w-full lg:w-auto md:mr-64 mb-6">
            <span class="inline-block text-sm text-(--b-background) hover:text-(--b-background) w-full sm:w-auto relative">
              @if ($elements['note'] && filled($data['note']))
              <span>{{ $data['note'] }}</span>
              @endif
              @if ($elements['extra_text'] && filled($data['extra_text']))
              <div class="absolute top-0 left-0 ml-18 -mt-1 min-w-max py-1 px-3 text-(--b-button-text) font-medium bg-(--b-accent) rounded-t-xl rounded-br-xl">{{ $data['extra_text'] }}</div>
              @endif
            </span>
          </div>
        </div>
        @if ($elements['menu'])
        <div class="w-1/2 xl:w-auto flex flex-wrap items-center justify-center -mb-6">@foreach ($pb->menu($data['menu']) as $link)
<a href="{{ $link['href'] ?? '#' }}" class="inline-block w-full lg:w-auto text-sm text-(--b-background) hover:text-(--b-background) mb-6 mr-14" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a>
@endforeach</div>
        @endif
      </div>
      @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
      <h2 class="font-heading text-center text-4xl text-(--b-background) mt-20 mb-8">{{ $data['extra_text_2'] }}</h2>
      @endif
      <div class="text-center mb-16">
        @if ($elements['link_2'])
        @include('page-builder.partials.button', ['button' => $data['link_2'], 'class' => 'pb-btn-secondary inline-block w-full sm:w-auto px-7 py-4 mb-4 sm:mb-0 mr-3 text-center font-medium border'])
        @endif
        @if ($elements['link_3'])
        @include('page-builder.partials.button', ['button' => $data['link_3'], 'class' => 'pb-btn-secondary inline-block w-full sm:w-auto px-7 py-4 mb-4 sm:mb-0 mr-3 text-center font-medium border'])
        @endif
        @if ($elements['link_4'])
        @include('page-builder.partials.button', ['button' => $data['link_4'], 'class' => 'pb-btn inline-block w-full sm:w-auto px-7 py-4 text-center font-medium'])
        @endif
      </div>
      <div class="text-center">
        @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
        <span class="text-(--b-background)/70">{{ $data['extra_text_3'] }}</span>
        @endif
        @if ($elements['link_5'])
        <x-pb::button :pb="$pb" :button="$data['link_5']" class="ml-4 inline-flex items-center font-medium text-(--b-accent) hover:text-(--b-accent)"><x-slot:after><svg width="14" height="11" viewbox="0 0 14 11" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7.89471 0L6.81484 0.972812L11.0771 4.8125L0 4.8125L0 6.1875L11.0771 6.1875L6.81484 10.0272L7.89471 11L14 5.5L7.89471 0Z" fill="currentColor"></path></svg></x-slot:after></x-pb::button>
        @endif
      </div>
    </div>
  </div>
  <div class="py-12 text-center bg-(--b-heading) text-(--b-background)">
    <div class="container px-4 mx-auto">
      <div class="sm:flex items-center justify-center mb-5">
        @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
        <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-10">
        @else
        <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
        @endif
        @if ($elements['copyright'] && filled($data['copyright']))
        <span class="block text-sm text-(--b-background) font-light">{{ $data['copyright'] }}</span>
        @endif
      </div>
      @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
      <p class="max-w-3xl mx-auto text-(--b-background)/70 text-xs font-light">{{ $data['extra_text_4'] }}</p>
      @endif
    </div>
  </div>
</div>
