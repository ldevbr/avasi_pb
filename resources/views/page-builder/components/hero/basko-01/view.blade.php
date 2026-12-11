<div class="overflow-hidden overflow-x-clip">
  <div class="overflow-hidden">
    <div class="container px-4 mx-auto">
      <div class="flex flex-wrap -m-8">
        <div class="w-full md:w-1/2 p-8">
          <div class="md:max-w-lg">
            @if ($elements['badge'] && filled($data['badge']))
            <span class="inline-block mb-8 px-3 py-1 text-(--b-heading) font-semibold bg-(--b-surface) rounded-full">{{ $data['badge'] }}</span>
            @endif
            <h1 class="font-heading mb-12 text-6xl md:text-7xl text-(--b-heading) tracking-tighter">{{ $data['title'] }}</h1>
            <div class="flex flex-wrap -m-2 mb-14">
              <div class="w-auto p-2">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-block px-5 py-4 font-semibold tracking-tight'])</div>
              @if ($elements['secondary_button'])
              <div class="w-auto p-2">
                <x-pb::button :pb="$pb" :button="$data['secondary_button']" class="pb-btn-secondary inline-flex items-center px-5 py-4 bg-transparent border"><x-slot:before><div class="inline-block"><svg class="mr-2.5" width="18" height="19" viewbox="0 0 18 19" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M3 12.5L3 13.25C3 14.4926 4.00736 15.5 5.25 15.5L12.75 15.5C13.9926 15.5 15 14.4926 15 13.25L15 12.5M12 9.5L9 12.5M9 12.5L6 9.5M9 12.5L9 3.5" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg></div></x-slot:before></x-pb::button>
              </div>
              @endif
            </div>
            <div class="max-w-md">
              <div class="flex flex-wrap -m-1.5">
                @if ($elements['avatars'] && filled($data['avatars']))
                <div class="w-auto p-1.5">
                  <div class="flex flex-wrap">
                    @foreach ($data['avatars'] as $item)
                    <div class="w-auto">
                      @include('page-builder.partials.image', ['image' => $item['avatar'], 'class' => '', 'placeholderClass' => 'size-10 rounded-full'])
                    </div>
                    @endforeach
                    </div>
                </div>
                @endif
                @if ($elements['note'] && filled($data['note']))
                <div class="flex-1 p-1.5">
                  <p class="text-(--b-heading) tracking-tight">{{ $data['note'] }}</p>
                </div>
                @endif
              </div>
            </div>
          </div>
        </div>
        @if ($elements['image'])
        <div class="w-full md:w-1/2 p-8">
          @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'transform hover:-translate-y-2 transition duration-500 w-full', 'placeholderClass' => 'transform hover:-translate-y-2 transition duration-500 w-full aspect-[4/3]'])
        </div>
        @endif
      </div>
    </div>
  </div>
</div>
