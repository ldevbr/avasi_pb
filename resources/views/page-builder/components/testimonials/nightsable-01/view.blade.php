<div class="relative overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="mb-20 md:max-w-3xl text-center mx-auto">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="inline-block mb-2.5 text-sm text-(--b-accent) font-medium tracking-tighter">{{ $data['badge'] }}</span>
      @endif
      <h2 class="font-heading text-7xl lg:text-8xl text-(--b-heading) tracking-tighter-xl">{{ $data['title'] }}</h2>
    </div>
    <div class="relative p-3 bg-gradient-radial-dark overflow-hidden border border-(--b-text)/30 rounded-4xl">
      <div class="relative z-10 flex flex-wrap lg:items-center -m-10">
        @if ($elements['image'])
        <div class="w-auto mx-auto md:ml-0 p-10">
          @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'w-full', 'placeholderClass' => 'w-full aspect-[4/3]'])
        </div>
        @endif
        <div class="flex-1 p-10">
          <div class="overflow-hidden">
            <div class="flex overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
              @foreach ($data['testimonials'] as $item)
              <div class="shrink-0 w-full snap-start">
                <h3 class="mb-20 text-3xl text-(--b-heading) tracking-tighter leading-snug md:max-w-2xl">{{ $item['quote'] }}</h3>
                <h4 class="text-(--b-heading) font-medium tracking-tighter">{{ $item['name'] }}</h4>
                <span class="mb-8 lg:mb-0 inline-block text-sm text-(--b-heading)">{{ $item['role'] }}</span>
              </div>
              @endforeach
              </div>
          </div>
          <div class="flex flex-wrap justify-center lg:justify-end pr-10 -m-2">
            <div class="w-auto p-2">
              <span class="group inline-block">
                <div class="flex items-center justify-center w-20 h-20 border border-(--b-text)/20 hover:border-(--b-text)/20 rounded-full transition duration-200">
                  <svg width="27" height="27" viewbox="0 0 27 27" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M10.7041 7.12817L4.15635 13.6759L10.7041 20.2237" stroke="white" stroke-width="1.61806" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                    <path d="M22.4941 13.6759H4.33949" stroke="white" stroke-width="1.61806" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                  </svg>
                </div>
              </span>
            </div>
            <div class="w-auto p-2">
              <span class="group inline-block">
                <div class="flex items-center justify-center w-20 h-20 border border-(--b-text)/20 hover:border-(--b-text)/20 rounded-full transition duration-200">
                  <svg width="27" height="27" viewbox="0 0 27 27" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M16.2959 7.12817L22.8437 13.6759L16.2959 20.2237" stroke="white" stroke-width="1.61806" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                    <path d="M4.50586 13.6759H22.6605" stroke="white" stroke-width="1.61806" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                  </svg>
                </div>
              </span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
