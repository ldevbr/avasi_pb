<div class="overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="flex flex-wrap -mx-4 items-center">
      <div class="w-full lg:w-5/12 px-4 mb-20 lg:mb-0">
        <div class="max-w-lg mx-auto lg:mx-0">
          <h2 class="font-heading text-6xl sm:text-7xl tracking-tighter mb-6 text-(--b-heading)">{{ $data['title'] }}</h2>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="max-w-md text-(--b-text) mb-10">{{ $data['subtitle'] }}</p>
          @endif
          <x-pb::button :pb="$pb" :button="$data['button']" class="pb-btn-secondary group inline-flex py-5 px-8 items-center justify-center leading-none font-medium border"><x-slot:after><span class="group-hover:rotate-45 transform transition duration-100"><svg width="10" height="10" viewbox="0 0 10 10" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M9 1L1 9" stroke="currentColor" stroke-width="1.3" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path><path d="M9 8.33571V1H1.66429" stroke="currentColor" stroke-width="1.3" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path></svg></span></x-slot:after></x-pb::button>
        </div>
      </div>
      <div class="w-full lg:w-7/12 px-4">
        <div class="hidden sm:block max-w-xl mx-auto lg:mr-0">
          @foreach ($data['logos'] as $item)
          <div class="flex justify-center">
            <div class="p-2">
              <div class="inline-flex h-20 w-20 p-2 items-center justify-center bg-(--b-background) rounded-3xl">
                @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => 'block', 'placeholderClass' => 'block h-8 w-28'])
              </div>
            </div>
            <div class="p-2">
              <div class="inline-flex h-20 w-20 p-2 items-center justify-center bg-(--b-background) rounded-3xl">
                @include('page-builder.partials.image', ['image' => $item['logo_2'], 'class' => 'block', 'placeholderClass' => 'block h-8 w-28'])
              </div>
            </div>
            <div class="p-2">
              <div class="inline-flex h-20 w-20 p-2 items-center justify-center bg-(--b-background) rounded-3xl">
                @include('page-builder.partials.image', ['image' => $item['logo_3'], 'class' => 'block', 'placeholderClass' => 'block h-8 w-28'])
              </div>
            </div>
            <div class="p-2">
              <div class="inline-flex h-20 w-20 p-2 items-center justify-center bg-(--b-background) rounded-3xl">
                @include('page-builder.partials.image', ['image' => $item['logo_4'], 'class' => 'block', 'placeholderClass' => 'block h-8 w-28'])
              </div>
            </div>
          </div>
          @endforeach
          <div class="flex justify-center">
            @foreach ($data['logos_2'] as $item)
            <div class="p-2">
              <div class="inline-flex h-20 w-20 p-2 items-center justify-center bg-(--b-background) rounded-3xl">
                @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'block w-full', 'placeholderClass' => 'block w-full aspect-[4/3]'])
              </div>
            </div>
            @endforeach
            </div>
          </div>
        <div class="sm:hidden">
          <div class="flex justify-center">
            @foreach ($data['logos_4'] as $item)
            <div class="p-2">
              <div class="inline-flex h-16 w-16 p-3 items-center justify-center bg-(--b-background) rounded-3xl">
                @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'block w-full', 'placeholderClass' => 'block w-full aspect-[4/3]'])
              </div>
            </div>
            @endforeach
            </div>
          @foreach ($data['logos_3'] as $item)
          <div class="flex justify-center">
            <div class="p-2">
              <div class="inline-flex h-16 w-16 p-3 items-center justify-center bg-(--b-background) rounded-3xl">
                @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'block w-full', 'placeholderClass' => 'block w-full aspect-[4/3]'])
              </div>
            </div>
            <div class="p-2">
              <div class="inline-flex h-16 w-16 p-3 items-center justify-center bg-(--b-background) rounded-3xl">
                @include('page-builder.partials.image', ['image' => $item['image_2'], 'class' => 'block w-full', 'placeholderClass' => 'block w-full aspect-[4/3]'])
              </div>
            </div>
            <div class="p-2">
              <div class="inline-flex h-16 w-16 p-3 items-center justify-center bg-(--b-background) rounded-3xl">
                @include('page-builder.partials.image', ['image' => $item['image_3'], 'class' => 'block w-full', 'placeholderClass' => 'block w-full aspect-[4/3]'])
              </div>
            </div>
            <div class="p-2">
              <div class="inline-flex h-16 w-16 p-3 items-center justify-center bg-(--b-background) rounded-3xl">
                @include('page-builder.partials.image', ['image' => $item['image_4'], 'class' => 'block w-full', 'placeholderClass' => 'block w-full aspect-[4/3]'])
              </div>
            </div>
          </div>
          @endforeach
          <div class="flex justify-center">
            @foreach ($data['logos_5'] as $item)
            <div class="p-2">
              <div class="inline-flex h-16 w-16 p-3 items-center justify-center bg-(--b-background) rounded-3xl">
                @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'block w-full', 'placeholderClass' => 'block w-full aspect-[4/3]'])
              </div>
            </div>
            @endforeach
            </div>
        </div>
      </div>
    </div>
  </div>
</div>
