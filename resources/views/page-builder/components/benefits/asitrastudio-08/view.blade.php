<div class="overflow-x-clip">
  <div class="pb-container">
    <h1 class="pb-title mb-20 text-(--b-heading)">{{ $data['title'] }}</h1>
    <div class="flex flex-wrap -mx-4">
      @foreach ($data['benefits'] as $item)
      <div class="w-full lg:w-1/2 px-4 mb-8 lg:mb-0">
        <div class="pb-card flex flex-col max-w-md mx-auto lg:max-w-none px-8 pt-16 h-full bg-(--b-background)">
          <div class="max-w-sm mx-auto mb-auto text-center">
            <span class="pb-heading block mb-5">{{ $item['title'] }}</span>
            <h3 class="mb-6 text-(--b-heading)">{{ $item['text'] }}</h3>
            <p class="text-(--b-text) mb-10">{{ $item['extra_text'] }}</p>
            <x-pb::button :pb="$pb" :button="$item['button']" class="pb-btn-secondary group"><x-slot:after><span class="group-hover:rotate-45 transform transition duration-100"><svg width="10" height="10" viewbox="0 0 10 10" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M9 1L1 9" stroke="currentColor" stroke-width="1.3" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path><path d="M9 8.33571V1H1.66429" stroke="currentColor" stroke-width="1.3" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path></svg></span></x-slot:after></x-pb::button>
          </div>
          @include('page-builder.partials.image', ['image' => $item['image'], 'role' => 'photo', 'frame' => 'block mt-20 mx-auto w-full aspect-[4/3] max-h-[40rem]'])
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
