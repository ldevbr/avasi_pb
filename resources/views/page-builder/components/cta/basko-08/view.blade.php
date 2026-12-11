<div class="overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="overflow-hidden rounded-xl">
      <div class="flex flex-wrap">
        <div class="flex-1 md:w-1/2">
          <div class="p-10 flex flex-col justify-between h-full bg-(--b-background)">
            <div class="mb-12">
              <h2 class="font-heading mb-8 text-6xl text-(--b-heading) tracking-tighter">{{ $data['title'] }}</h2>
            </div>
            <div class="inline-block">
              @if ($elements['subtitle'] && filled($data['subtitle']))
              <p class="mb-6 text-xl text-(--b-heading) tracking-tight">{{ $data['subtitle'] }}</p>
              @endif
              @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-block px-5 py-4 font-semibold tracking-tight'])
            </div>
          </div>
        </div>
        <div class="w-full md:w-1/2">
          <div class="relative h-full overflow-hidden">
            <div class="absolute bottom-10 left-11 z-10 p-5">
              <span class="p-5 flex items-center bg-(--b-heading) hover:bg-(--b-heading) rounded-lg transition duration-200 focus:ring-4 focus:ring-(--b-background)/20 text-(--b-background)">
                <div class="inline-block mr-4">
                  <svg width="13" height="16" viewbox="0 0 13 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12.5 8.86602C13.1667 8.48112 13.1667 7.51887 12.5 7.13397L2 1.0718C1.33333 0.686897 0.5 1.16802 0.5 1.93782L0.5 14.0622C0.5 14.832 1.33333 15.3131 2 14.9282L12.5 8.86602Z" fill="currentColor"></path>
                  </svg>
                </div>
                @if ($elements['note'] && filled($data['note']))
                <span class="mr-2 font-semibold tracking-tight">{{ $data['note'] }}</span>
                @endif
                <div class="inline-block mr-2">
                  <svg width="5" height="6" viewbox="0 0 5 6" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="2.5" cy="3" r="2.5" fill="currentColor"></circle></svg>
                </div>
                @if ($elements['extra_text'] && filled($data['extra_text']))
                <span class="font-semibold tracking-tight">{{ $data['extra_text'] }}</span>
                @endif
              </span>
            </div>
            @if ($elements['image'])
            @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'w-full h-full object-cover transform hover:scale-105 transition duration-500', 'placeholderClass' => 'w-full h-full object-cover transform hover:scale-105 transition duration-500'])
            @endif
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
