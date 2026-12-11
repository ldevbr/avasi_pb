<div class="relative overflow-x-clip">
  <div class="relative z-10 overflow-hidden">
    <div class="container px-4 mx-auto">
      <div class="text-center">
        @if ($elements['badge'] && filled($data['badge']))
        <p class="mb-5 text-sm text-(--b-accent) font-semibold uppercase tracking-px">{{ $data['badge'] }}</p>
        @endif
        <h1 class="mb-9 text-6xl md:text-8xl xl:text-9xl font-bold font-heading tracking-px-n leading-none text-(--b-heading)">{{ $data['title'] }}</h1>
        <div class="mb-7 md:inline-block">
          @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn py-4 px-6 w-full font-semibold border ease-in-out'])
        </div>
        <div class="mb-16 block">
          <span class="inline-block text-(--b-heading) hover:text-(--b-heading)">
            <div class="flex flex-wrap items-center -m-1.5">
              <div class="w-auto p-1.5">
                <svg width="11" height="13" viewbox="0 0 11 13" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M4.18003 11.4261C2.8586 12.3918 1 11.448 1 9.81135V3.43865C1 1.80198 2.8586 0.858209 4.18003 1.82387L8.5403 5.01022C9.63359 5.80916 9.63359 7.44084 8.5403 8.23978L4.18003 11.4261Z" stroke="currentColor" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
              </div>
              @if ($elements['note'] && filled($data['note']))
              <div class="w-auto p-1.5">
                <p class="font-medium">{{ $data['note'] }}</p>
              </div>
              @endif
            </div>
          </span>
        </div>
        @if ($elements['image'])
        <div class="relative mx-auto">
          @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'mx-auto transform hover:scale-105 transition ease-in-out duration-1000 w-full', 'placeholderClass' => 'mx-auto transform hover:scale-105 transition ease-in-out duration-1000 w-full aspect-[4/3]'])
        </div>
        @endif
      </div>
    </div>
  </div>
</div>
