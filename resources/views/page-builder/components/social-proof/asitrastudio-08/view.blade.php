<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-wrap -mx-4 items-center">
      <div class="w-full lg:w-5/12 px-4 mb-20 lg:mb-0">
        <div class="max-w-lg mx-auto lg:mx-0">
          <h2 class="pb-title mb-6 text-(--b-heading)">{{ $data['title'] }}</h2>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="pb-lead max-w-md text-(--b-text) mb-10">{{ $data['subtitle'] }}</p>
          @endif
          <x-pb::button :pb="$pb" :button="$data['button']" class="pb-btn-secondary group"><x-slot:after><span class="group-hover:rotate-45 transform transition duration-100"><svg width="10" height="10" viewbox="0 0 10 10" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M9 1L1 9" stroke="currentColor" stroke-width="1.3" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path><path d="M9 8.33571V1H1.66429" stroke="currentColor" stroke-width="1.3" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path></svg></span></x-slot:after></x-pb::button>
        </div>
      </div>
      <div class="w-full lg:w-7/12 px-4">
        <div class="hidden sm:block max-w-xl mx-auto lg:mr-0">
          @foreach ($data['logos'] as $item)
          <div class="flex justify-center">
            <div class="p-2">
              <div class="pb-card inline-flex h-20 w-20 p-2 items-center justify-center bg-(--b-background)">
                @include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'block h-10 w-32'])
              </div>
            </div>
            <div class="p-2">
              <div class="pb-card inline-flex h-20 w-20 p-2 items-center justify-center bg-(--b-background)">
                @include('page-builder.partials.image', ['image' => $item['logo_2'], 'role' => 'logo', 'frame' => 'block h-10 w-32'])
              </div>
            </div>
            <div class="p-2">
              <div class="pb-card inline-flex h-20 w-20 p-2 items-center justify-center bg-(--b-background)">
                @include('page-builder.partials.image', ['image' => $item['logo_3'], 'role' => 'logo', 'frame' => 'block h-10 w-32'])
              </div>
            </div>
            <div class="p-2">
              <div class="pb-card inline-flex h-20 w-20 p-2 items-center justify-center bg-(--b-background)">
                @include('page-builder.partials.image', ['image' => $item['logo_4'], 'role' => 'logo', 'frame' => 'block h-10 w-32'])
              </div>
            </div>
          </div>
          @endforeach
          <div class="flex justify-center">
            @foreach ($data['logos_2'] as $item)
            <div class="p-2">
              <div class="pb-card inline-flex h-20 w-20 p-2 items-center justify-center bg-(--b-background)">
                @include('page-builder.partials.image', ['image' => $item['image'], 'role' => 'photo', 'frame' => 'block w-full aspect-[4/3] max-h-[40rem]'])
              </div>
            </div>
            @endforeach
            </div>
          </div>
        <div class="sm:hidden">
          <div class="flex justify-center">
            @foreach ($data['logos_4'] as $item)
            <div class="p-2">
              <div class="pb-card inline-flex h-16 w-16 p-3 items-center justify-center bg-(--b-background)">
                @include('page-builder.partials.image', ['image' => $item['image'], 'role' => 'photo', 'frame' => 'block w-full aspect-[4/3] max-h-[40rem]'])
              </div>
            </div>
            @endforeach
            </div>
          @foreach ($data['logos_3'] as $item)
          <div class="flex justify-center">
            <div class="p-2">
              <div class="pb-card inline-flex h-16 w-16 p-3 items-center justify-center bg-(--b-background)">
                @include('page-builder.partials.image', ['image' => $item['image'], 'role' => 'photo', 'frame' => 'block w-full aspect-[4/3] max-h-[40rem]'])
              </div>
            </div>
            <div class="p-2">
              <div class="pb-card inline-flex h-16 w-16 p-3 items-center justify-center bg-(--b-background)">
                @include('page-builder.partials.image', ['image' => $item['image_2'], 'role' => 'photo', 'frame' => 'block w-full aspect-[4/3] max-h-[40rem]'])
              </div>
            </div>
            <div class="p-2">
              <div class="pb-card inline-flex h-16 w-16 p-3 items-center justify-center bg-(--b-background)">
                @include('page-builder.partials.image', ['image' => $item['image_3'], 'role' => 'photo', 'frame' => 'block w-full aspect-[4/3] max-h-[40rem]'])
              </div>
            </div>
            <div class="p-2">
              <div class="pb-card inline-flex h-16 w-16 p-3 items-center justify-center bg-(--b-background)">
                @include('page-builder.partials.image', ['image' => $item['image_4'], 'role' => 'photo', 'frame' => 'block w-full aspect-[4/3] max-h-[40rem]'])
              </div>
            </div>
          </div>
          @endforeach
          <div class="flex justify-center">
            @foreach ($data['logos_5'] as $item)
            <div class="p-2">
              <div class="pb-card inline-flex h-16 w-16 p-3 items-center justify-center bg-(--b-background)">
                @include('page-builder.partials.image', ['image' => $item['image'], 'role' => 'photo', 'frame' => 'block w-full aspect-[4/3] max-h-[40rem]'])
              </div>
            </div>
            @endforeach
            </div>
        </div>
      </div>
    </div>
  </div>
</div>
