<div class="overflow-hidden">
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
                @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary inline-flex items-center px-5 py-4 bg-transparent border'])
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
