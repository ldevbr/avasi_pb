<div class="overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap lg:items-center -m-8">
      <div class="w-full md:w-1/2 p-8">
        <div class="md:max-w-lg">
          <h2 class="font-heading mb-6 text-6xl tracking-tighter text-(--b-heading)">{{ $data['title'] }}</h2>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="text-xl mb-11">{{ $data['subtitle'] }}</p>
          @endif
          <x-pb::button :pb="$pb" :button="$data['button']" class="flex items-center font-semibold hover:text-(--b-accent) tracking-tight transition duration-200"><x-slot:after><div class="inline-block"><svg width="23" height="24" viewbox="0 0 23 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M8.95693 7.75693L15.5566 7.75693M15.5566 7.75693L15.5566 14.3566M15.5566 7.75693L7.07132 16.2422" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path></svg></div></x-slot:after></x-pb::button>
        </div>
      </div>
      @if ($elements['image'])
      <div class="w-full md:w-1/2 p-8">
        <div class="mx-auto">
          @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'transform hover:-translate-y-2 transition duration-500 w-full', 'placeholderClass' => 'transform hover:-translate-y-2 transition duration-500 w-full aspect-[4/3]'])
        </div>
      </div>
      @endif
    </div>
  </div>
</div>
