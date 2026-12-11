<div class="overflow-x-clip">
  <div class="container mx-auto px-4">
    <h1 class="font-heading text-6xl sm:text-8xl md:text-9xl tracking-tighter mb-20 text-(--b-heading)">{{ $data['title'] }}</h1>
    <div class="flex flex-wrap -mx-3">
      @foreach ($data['benefits'] as $item)
      <div class="w-full lg:w-1/3 px-3 mb-8 lg:mb-0">
        <div class="max-w-md mx-auto pb-12 pt-16 px-6 md:px-10 bg-(--b-background) rounded-4xl">
          <div class="max-w-xs mx-auto text-center">
            <span class="inline-block mx-auto mb-8">
              <svg width="41" height="41" viewbox="0 0 41 41" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M14.5221 32.4582H13.668C6.83464 32.4582 3.41797 30.7498 3.41797 22.2082V13.6665C3.41797 6.83317 6.83464 3.4165 13.668 3.4165H27.3346C34.168 3.4165 37.5846 6.83317 37.5846 13.6665V22.2082C37.5846 29.0415 34.168 32.4582 27.3346 32.4582H26.4805C25.9509 32.4582 25.4384 32.7144 25.1138 33.1415L22.5513 36.5582C21.4238 38.0615 19.5788 38.0615 18.4513 36.5582L15.8888 33.1415C15.6155 32.7657 14.9834 32.4582 14.5221 32.4582Z" stroke="black" stroke-width="2.5625" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                <path d="M27.3292 18.7917H27.3445" stroke="black" stroke-width="3.41667" stroke-linecap="round" stroke-linejoin="round"></path>
                <path d="M20.4893 18.7917H20.5047" stroke="black" stroke-width="3.41667" stroke-linecap="round" stroke-linejoin="round"></path>
                <path d="M13.6573 18.7917H13.6726" stroke="black" stroke-width="3.41667" stroke-linecap="round" stroke-linejoin="round"></path>
              </svg>
            </span>
            <h4 class="text-2xl lg:text-3xl tracking-tight mb-8 text-(--b-heading)">{{ $item['title'] }}</h4>
            <x-pb::button :pb="$pb" :button="$item['button']" class="pb-btn-secondary group inline-flex items-center leading-none font-medium pb-2 border-b-2"><x-slot:after><span class="group-hover:rotate-45 transform transition duration-100"><svg width="11" height="11" viewbox="0 0 11 11" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M9.5 1.5L1.5 9.5" stroke="black" stroke-width="1.3" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path><path d="M9.5 8.83571V1.5H2.16429" stroke="black" stroke-width="1.3" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path></svg></span></x-slot:after></x-pb::button>
          </div>
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
