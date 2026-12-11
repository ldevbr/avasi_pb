<div class="overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap items-center -m-8">
      <div class="w-full md:w-1/2 p-8">
        <div class="md:max-w-md">
          <h2 class="font-heading mb-4 text-6xl tracking-tighter text-(--b-heading)">{{ $data['title'] }}</h2>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="mb-20 text-xl tracking-tight">{{ $data['subtitle'] }}</p>
          @endif
          <ul class="flex flex-col -m-3">
            <li class="flex items-center p-3">
              <x-pb::button :pb="$pb" :button="$data['button']" class="flex items-center text-(--b-accent) hover:text-(--b-accent) transition duration-500"><x-slot:after><div class="inline-block"><svg width="18" height="18" viewbox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M10.5 3.75L15.75 9M15.75 9L10.5 14.25M15.75 9L2.25 9" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg></div></x-slot:after></x-pb::button>
            </li>
            @if ($elements['secondary_button'])
            <li class="flex items-center p-3">
              <x-pb::button :pb="$pb" :button="$data['secondary_button']" class="flex items-center text-inherit hover:text-(--b-accent) transition duration-500"><x-slot:after><div class="inline-block"><svg width="18" height="18" viewbox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M10.5 3.75L15.75 9M15.75 9L10.5 14.25M15.75 9L2.25 9" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg></div></x-slot:after></x-pb::button>
            </li>
            @endif
            @if ($elements['link'])
            <li class="flex items-center p-3">
              <x-pb::button :pb="$pb" :button="$data['link']" class="flex items-center text-inherit hover:text-(--b-accent) transition duration-500"><x-slot:after><div class="inline-block"><svg width="18" height="18" viewbox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M10.5 3.75L15.75 9M15.75 9L10.5 14.25M15.75 9L2.25 9" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg></div></x-slot:after></x-pb::button>
            </li>
            @endif
          </ul>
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
