<div class="overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="flex flex-wrap -mx-4">
      <div class="w-full lg:w-1/2 px-4 mb-12 lg:mb-0">
        <div class="max-w-lg mx-auto">
          @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
          <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="block h-7">
          @else
          <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
          @endif
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="max-w-sm text-(--b-text)">{{ $data['subtitle'] }}</p>
          @endif
        </div>
      </div>
      <div class="w-full lg:w-1/2 px-4">
        <div class="max-w-lg xl:max-w-xl mx-auto xl:mr-0">
          <div class="mb-6 pb-6 border-b border-(--b-text)/20">
            <div class="-mb-4">
              <x-pb::button :pb="$pb" :button="$data['button']" class="pb-btn inline-flex mb-4 mr-10 items-center font-bold text-transparent bg-clip-text"><x-slot:before><svg width="18" height="14" viewbox="0 0 18 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1.5 3.66675L8.0755 8.05041C8.63533 8.42364 9.36467 8.42364 9.9245 8.05041L16.5 3.66675M3.16667 12.8334H14.8333C15.7538 12.8334 16.5 12.0872 16.5 11.1667V2.83341C16.5 1.91294 15.7538 1.16675 14.8333 1.16675H3.16667C2.24619 1.16675 1.5 1.91294 1.5 2.83341V11.1667C1.5 12.0872 2.24619 12.8334 3.16667 12.8334Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path></svg></x-slot:before></x-pb::button>
              @if ($elements['secondary_button'])
              <x-pb::button :pb="$pb" :button="$data['secondary_button']" class="pb-btn inline-flex mb-4 items-center font-bold text-transparent bg-clip-text"><x-slot:before><svg width="18" height="18" viewbox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1.5 3.16667C1.5 2.24619 2.24619 1.5 3.16667 1.5H5.89937C6.25806 1.5 6.57651 1.72953 6.68994 2.06981L7.93811 5.81434C8.06926 6.20777 7.89115 6.63776 7.52022 6.82322L5.63917 7.76375C6.55771 9.80101 8.19898 11.4423 10.2363 12.3608L11.1768 10.4798C11.3622 10.1088 11.7922 9.93074 12.1857 10.0619L15.9302 11.3101C16.2705 11.4235 16.5 11.7419 16.5 12.1006V14.8333C16.5 15.7538 15.7538 16.5 14.8333 16.5H14C7.09644 16.5 1.5 10.9036 1.5 4V3.16667Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path></svg></x-slot:before></x-pb::button>
              @endif
            </div>
          </div>
          <div class="flex -mb-2 flex-wrap items-center">
            @if ($elements['link'])
            @include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'pb-btn-secondary inline-block mb-2 mr-8 xl:mr-12 font-bold text-transparent bg-clip-text'])
            @endif
            @if ($elements['link_2'])
            @include('page-builder.partials.button', ['button' => $data['link_2'], 'class' => 'pb-btn-secondary inline-block mb-2 mr-8 xl:mr-12 font-bold text-transparent bg-clip-text'])
            @endif
            @if ($elements['link_3'])
            @include('page-builder.partials.button', ['button' => $data['link_3'], 'class' => 'pb-btn-secondary inline-block mb-2 mr-8 xl:mr-12 font-bold text-transparent bg-clip-text'])
            @endif
            @if ($elements['link_4'])
            @include('page-builder.partials.button', ['button' => $data['link_4'], 'class' => 'pb-btn-secondary inline-block mb-2 mr-8 xl:mr-12 font-bold text-transparent bg-clip-text'])
            @endif
            @if ($elements['link_5'])
            @include('page-builder.partials.button', ['button' => $data['link_5'], 'class' => 'pb-btn-secondary inline-block mb-2 font-bold text-transparent bg-clip-text'])
            @endif
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
