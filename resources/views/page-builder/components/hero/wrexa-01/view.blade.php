<div class="overflow-hidden overflow-x-clip">
  <div class="flex flex-wrap">
    <div class="w-full lg:w-2/5 xl:w-1/2 relative order-last lg:order-first">
      @if ($elements['image'])
      @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'block w-full h-192 object-cover', 'placeholderClass' => 'block w-full h-192 object-cover'])
      @endif
      <div class="h-26 bg-(--b-heading) text-(--b-background)"></div>
    </div>
    <div class="w-full lg:w-3/5 xl:w-1/2 bg-(--b-background) relative">
      <div class="px-4 pt-32 pb-16">
        <div class="max-w-lg mx-auto">
          <div class="mb-32">
            <h1 class="font-heading text-5xl sm:text-6xl text-(--b-heading) mb-10">{{ $data['title'] }}</h1>
            <x-pb::button :pb="$pb" :button="$data['button']" class="inline-flex items-center text-lg text-(--b-heading)"><x-slot:after><svg width="16" height="16" viewbox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M14.9983 2.97487L12.8444 2.94712L12.9539 11.4487L1.76433 0.259107L0.261729 1.76171L11.4513 12.9513L2.94974 12.8418L2.97749 14.9957L15.1552 15.1525L14.9983 2.97487Z" fill="white"></path></svg></x-slot:after></x-pb::button>
          </div>
          @if ($elements['secondary_button'])
          @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn inline-block w-full sm:w-auto px-7 py-4 mb-40 text-center font-medium'])
          @endif
          <div>
            @if ($elements['link'])
            @include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'inline-block mr-24 text-(--b-text) hover:text-(--b-text) text-sm'])
            @endif
            @if ($elements['link_2'])
            @include('page-builder.partials.button', ['button' => $data['link_2'], 'class' => 'inline-block text-(--b-text) hover:text-(--b-text) text-sm'])
            @endif</div>
        </div>
      </div>
    </div>
  </div>
</div>
