<div class="relative overflow-hidden overflow-x-clip">
  @if ($elements['image'])
  <div class="hidden xl:block absolute top-0 left-0 h-full w-1/2 mt-18">
    @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'block h-full w-full object-cover', 'placeholderClass' => 'block h-full w-full object-cover'])
  </div>
  @endif
  <div class="bg-(--b-background)">
    <div class="container px-4 mx-auto">
      <div class="w-full xl:w-1/2 pt-24 md:pt-40 xl:py-56 ml-auto">
        <div class="max-w-lg mx-auto xxl:mr-0 mb-24 xl:mb-0">
          <div>
            <h1 class="font-heading text-5xl sm:text-6xl md:text-7xl 3xl:text-8xl text-(--b-heading) mb-20">{{ $data['title'] }}</h1>
            <div>
              <x-pb::button :pb="$pb" :button="$data['button']" class="inline-flex mb-20 items-center text-(--b-heading)"><x-slot:after><svg width="16" height="16" viewbox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M14.9983 2.97487L12.8444 2.94712L12.9539 11.4487L1.76433 0.259107L0.261729 1.76171L11.4513 12.9513L2.94974 12.8418L2.97749 14.9957L15.1552 15.1525L14.9983 2.97487Z" fill="currentColor"></path></svg></x-slot:after></x-pb::button>
            </div>
            @if ($elements['secondary_button'])
            @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn inline-block w-full sm:w-auto px-7 py-4 text-center font-medium'])
            @endif
          </div>
        </div>
        @if ($elements['image_2'])
        @include('page-builder.partials.image', ['image' => $data['image_2'], 'class' => 'block xl:hidden w-full', 'placeholderClass' => 'block xl:hidden w-full aspect-[4/3]'])
        @endif
      </div>
    </div>
  </div>
</div>
