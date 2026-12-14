<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="my-16">
      <div class="pb-container">
        <div class="max-w-4xl mx-auto text-center mb-12">
          @if ($elements['badge'] && filled($data['badge']))
          <span class="pb-eyebrow text-(--b-heading)">{{ $data['badge'] }}</span>
          @endif
          <h2 class="pb-display mt-4 mb-8 text-(--b-heading)">{{ $data['title'] }}</h2>
          @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary w-full lg:w-auto mb-3 lg:mb-0 lg:mr-3'])
          @if ($elements['secondary_button'])
          @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary w-full lg:w-auto'])
          @endif
        </div>
        @if ($elements['link'])
        <x-pb::button :pb="$pb" :button="$data['link']" class="pb-link block mx-auto"><x-slot:before><svg class="w-16 h-16 md:w-18 md:h-18 mb-2 mx-auto" xmlns="http://www.w3.org/2000/svg" viewbox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z" clip-rule="evenodd"></path></svg></x-slot:before></x-pb::button>
        @endif
      </div>
    </div>
  </div>
</div>
