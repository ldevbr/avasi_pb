<div class="overflow-x-clip">
  <div class="flex w-full lg:h-full">
    @if ($elements['image'])
    <div class="hidden lg:block lg:relative lg:w-1/3 bg-(--b-accent)">
      <div class="absolute right-0 md:-mr-32 mt-24 flex items-center">
        @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'lg:max-w-lg w-full aspect-[4/3] max-h-[40rem]'])
      </div>
    </div>
    @endif
    <div class="flex-1 lg:pl-32 py-20 lg:py-16">
      <div class="max-w-2xl px-4 mx-auto lg:ml-0">
        <h3 class="pb-title mb-8 text-(--b-heading)">{{ $data['title'] }}</h3>
        @if ($elements['items'] && filled($data['items']))
        <ul class="space-y-8">
            @foreach ($data['items'] as $item)
            <li>
                <x-pb::button :pb="$pb" :button="$item['button']" class="pb-link w-full flex justify-between items-center text-left"><x-slot:after><span class="inline-block transform"><svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewbox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg></span></x-slot:after></x-pb::button>
                  <div class="duration-500">
                      <p class="mt-2 text-(--b-text)">{{ $item['text'] }}</p>
                  </div>
            </li>
            @endforeach
            </ul>
        @endif
      </div>
    </div>
  </div>
</div>
