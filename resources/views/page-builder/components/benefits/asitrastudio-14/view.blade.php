<div class="overflow-x-clip">
  <div class="container mx-auto px-4">
    <h1 class="font-heading text-6xl sm:text-8xl md:text-9xl tracking-tighter mb-20 text-(--b-heading)">{{ $data['title'] }}</h1>
    <div class="max-w-2xl mx-auto lg:max-w-none">
      <div class="flex flex-wrap -mx-4">
        @foreach ($data['benefits'] as $item)
        <div class="w-full sm:w-1/2 lg:w-1/4 px-4 mb-10 lg:mb-0">
          <div class="max-w-xs pr-10 xl:pr-20 mx-auto">
            <div class="flex w-18 h-18 mb-8 items-center justify-center bg-(--b-heading) rounded-3xl text-(--b-background)">
              <svg width="30" height="30" viewbox="0 0 30 30" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M10.625 23.75H10C5 23.75 2.5 22.5 2.5 16.25V10C2.5 5 5 2.5 10 2.5H20C25 2.5 27.5 5 27.5 10V16.25C27.5 21.25 25 23.75 20 23.75H19.375C18.9875 23.75 18.6125 23.9375 18.375 24.25L16.5 26.75C15.675 27.85 14.325 27.85 13.5 26.75L11.625 24.25C11.425 23.975 10.9625 23.75 10.625 23.75Z" stroke="white" stroke-width="1.875" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                <path d="M19.9931 13.75H20.0044" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"></path>
                <path d="M14.9931 13.75H15.0044" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"></path>
                <path d="M9.99313 13.75H10.0044" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"></path>
              </svg>
            </div>
            <h4 class="text-xl tracking-tight mb-6 text-(--b-heading)">{{ $item['title'] }}</h4>
            <p class="text-(--b-text)">{{ $item['text'] }}</p>
          </div>
        </div>
        @endforeach
        </div>
    </div>
  </div>
</div>
