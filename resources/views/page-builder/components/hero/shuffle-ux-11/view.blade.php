<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="my-16">
      <div class="container px-4 mx-auto">
        <div class="max-w-4xl mx-auto text-center mb-12">
          @if ($elements['badge'] && filled($data['badge']))
          <span class="text-(--b-heading)">{{ $data['badge'] }}</span>
          @endif
          <h2 class="mt-4 mb-8 text-5xl lg:text-6xl text-(--b-heading) font-bold font-heading">{{ $data['title'] }}</h2>
          @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary inline-block w-full lg:w-auto py-3 px-6 mb-3 lg:mb-0 lg:mr-3 font-semibold border'])
          @if ($elements['secondary_button'])
          @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary inline-block w-full lg:w-auto py-3 px-6 font-bold border'])
          @endif
        </div>
        @if ($elements['link'])
        <x-pb::button :pb="$pb" :button="$data['link']" class="block mx-auto text-(--b-heading) hover:text-(--b-heading)"><x-slot:before><svg class="w-16 h-16 md:w-18 md:h-18 mb-2 mx-auto" xmlns="http://www.w3.org/2000/svg" viewbox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z" clip-rule="evenodd"></path></svg></x-slot:before></x-pb::button>
        @endif
      </div>
    </div>
  </div>
</div>
