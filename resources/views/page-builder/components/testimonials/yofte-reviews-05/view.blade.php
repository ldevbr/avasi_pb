<div class="relative overflow-x-hidden overflow-x-clip">
  <div class="relative container px-4 mx-auto">
    <h2 class="mb-10 xl:mb-20 text-5xl text-(--b-heading) font-bold font-heading">{{ $data['title'] }}</h2>
    <div class="flex xl:hidden items-center mb-20">
      <span class="flex items-center justify-center w-12 h-12 mr-5 bg-(--b-accent)/30 hover:bg-(--b-accent) rounded-md">
        <svg width="8" height="12" viewbox="0 0 8 12" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M3.02344 5.99748L7.14844 10.1225L5.97043 11.3008L0.66742 5.99748L5.97043 0.694179L7.14844 1.87248L3.02344 5.99748Z" fill="white"></path>
        </svg>
      </span>
      <span class="flex items-center justify-center w-12 h-12 bg-(--b-accent)/30 hover:bg-(--b-accent) rounded-md">
        <svg width="8" height="12" viewbox="0 0 8 12" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M4.97656 6.00252L0.851562 1.87752L2.02957 0.699219L7.33258 6.00252L2.02957 11.3058L0.851562 10.1275L4.97656 6.00252Z" fill="white"></path>
        </svg>
      </span>
    </div>
    <div class="relative max-w-4xl mx-auto">
      <span class="hidden xl:flex absolute z-50 top-1/2 left-0 -ml-32 -mt-12 transform translate-y-1/2 items-center justify-center w-12 h-12 bg-(--b-accent)/30 hover:bg-(--b-accent) rounded-md">
        <svg width="8" height="12" viewbox="0 0 8 12" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M3.02344 5.99748L7.14844 10.1225L5.97043 11.3008L0.66742 5.99748L5.97043 0.694179L7.14844 1.87248L3.02344 5.99748Z" fill="white"></path>
        </svg>
      </span>
      <span class="hidden xl:flex absolute z-50 top-1/2 right-0 -mr-32 -mt-12 transform translate-y-1/2 items-center justify-center w-12 h-12 bg-(--b-accent)/30 hover:bg-(--b-accent) rounded-md">
        <svg width="8" height="12" viewbox="0 0 8 12" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M4.97656 6.00252L0.851562 1.87752L2.02957 0.699219L7.33258 6.00252L2.02957 11.3058L0.851562 10.1275L4.97656 6.00252Z" fill="white"></path>
        </svg>
      </span>
      <div class="overflow-hidden">
        <div class="flex overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
          @foreach ($data['testimonials'] as $item)
          <div class="shrink-0 w-full px-5 snap-start">
            <div class="relative">
              <div class="relative mx-auto mb-20 py-12 md:py-28 bg-(--b-accent)/30">
                @include('page-builder.partials.image', ['image' => $item['avatar'], 'class' => 'w-32 h-32 mb-10 mx-auto rounded-full', 'placeholderClass' => 'w-32 h-32 mb-10 mx-auto rounded-full size-10'])
                <div class="relative max-w-2xl px-4 mx-auto">
                  <div class="max-w-md mx-auto px-4">
                    <h3 class="mb-16 text-2xl font-bold font-heading text-(--b-heading)">{{ $item['quote'] }}</h3>
                    <p class="text-(--b-heading)">{{ $item['name'] }}</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
          @endforeach
          </div>
      </div>
    </div>
    <div class="text-center">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-block font-bold font-heading py-5 px-8 uppercase'])</div>
  </div>
</div>
