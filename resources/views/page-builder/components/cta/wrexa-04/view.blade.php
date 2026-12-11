<div class="relative overflow-hidden overflow-x-clip">
  <div class="bg-(--b-heading) h-16 text-(--b-background)">
  </div>
  <div class="container px-4 mx-auto">
    <div class="pt-40 sm:pt-64">
      <h1 class="text-6xl xl:text-8xl 3xl:text-9xl text-(--b-heading) font-medium mb-20">{{ $data['title'] }}</h1>
      <div>
        <x-pb::button :pb="$pb" :button="$data['button']" class="inline-flex mb-20 items-center text-(--b-heading)"><x-slot:after><svg width="16" height="16" viewbox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M14.9983 2.97487L12.8444 2.94712L12.9539 11.4487L1.76433 0.259107L0.261729 1.76171L11.4513 12.9513L2.94974 12.8418L2.97749 14.9957L15.1552 15.1525L14.9983 2.97487Z" fill="currentColor"></path></svg></x-slot:after></x-pb::button>
      </div>
      @if ($elements['secondary_button'])
      @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn inline-block w-full sm:w-auto px-7 py-4 text-center font-medium'])
      @endif
    </div>
  </div>
</div>
