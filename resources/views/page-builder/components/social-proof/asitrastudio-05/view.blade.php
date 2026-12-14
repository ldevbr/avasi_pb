<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="max-w-xl lg:max-w-none mx-auto">
      <div class="flex flex-wrap -mx-4 items-center">
        <div class="w-full lg:w-5/12 px-4 mb-20 lg:mb-0">
          <div class="max-w-lg">
            @if ($elements['badge'] && filled($data['badge']))
            <span class="pb-eyebrow inline-block mb-4 py-2 px-3 text-(--b-heading) group-hover:text-(--b-background) border-(--b-text)/20 group-hover:bg-(--b-heading) rounded-full transition duration-200">{{ $data['badge'] }}</span>
            @endif
            <h2 class="pb-title mb-10 text-(--b-heading)">{{ $data['title'] }}</h2>
            <x-pb::button :pb="$pb" :button="$data['button']" class="pb-btn-secondary group"><x-slot:after><span class="group-hover:rotate-45 transform transition duration-100"><svg width="11" height="11" viewbox="0 0 11 11" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M9.5 1.5L1.5 9.5" stroke="black" stroke-width="1.3" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path><path d="M9.5 8.83571V1.5H2.16429" stroke="black" stroke-width="1.3" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path></svg></span></x-slot:after></x-pb::button>
          </div>
        </div>
        <div class="w-full lg:w-7/12 px-4">
          <div class="max-w-xl lg:ml-auto">
            <div class="flex flex-wrap -mx-4 -mb-4">
              @foreach ($data['logos'] as $item)
              <div class="w-full sm:w-1/2 sm:w-1/3 px-4 mb-4">
                <div class="pb-card flex h-28 p-2 items-center justify-center bg-(--b-background)">
                  @include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'block mx-auto h-10 w-32'])
                </div>
              </div>
              @endforeach
              </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
