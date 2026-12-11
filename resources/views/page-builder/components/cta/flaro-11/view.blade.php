<div class="relative overflow-hidden overflow-x-clip">
  <div class="relative z-10 container px-4 mx-auto">
    <div class="flex flex-wrap -m-8">
      @if ($elements['image'])
      <div class="w-full md:w-auto p-8">
        <span>
          @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'mx-auto transform hover:translate-y-4 transition ease-in-out duration-1000 w-full', 'placeholderClass' => 'mx-auto transform hover:translate-y-4 transition ease-in-out duration-1000 w-full aspect-[4/3]'])
        </span>
      </div>
      @endif
      <div class="w-full md:flex-1 p-8">
        <div class="md:max-w-2xl mx-auto text-center">
          <h2 class="mb-10 text-6xl md:text-7xl font-bold font-heading text-center tracking-px-n leading-tight text-(--b-heading)">{{ $data['title'] }}</h2>
          <div class="mb-12 md:inline-block">
            @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn py-4 px-6 w-full font-semibold border shadow-2xl ease-in-out'])
          </div>
          <div class="md:max-w-sm mx-auto">
            <div class="flex flex-wrap -m-2">
              <div class="w-auto p-2">
                <svg class="mt-1" width="26" height="20" viewbox="0 0 26 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M0 20V14.2777C0 12.6321 0.306867 10.921 0.920601 9.14446C1.55293 7.34923 2.40844 5.65685 3.48712 4.06732C4.58441 2.45909 5.81187 1.10332 7.16953 0L11.8562 3.0575C10.7589 4.72183 9.83834 6.46096 9.09442 8.2749C8.3691 10.0701 8.01574 12.0524 8.03433 14.2216V20H0ZM14.1438 20V14.2777C14.1438 12.6321 14.4506 10.921 15.0644 9.14446C15.6967 7.34923 16.5522 5.65685 17.6309 4.06732C18.7282 2.45909 19.9557 1.10332 21.3133 0L26 3.0575C24.9027 4.72183 23.9821 6.46096 23.2382 8.2749C22.5129 10.0701 22.1595 12.0524 22.1781 14.2216V20H14.1438Z" fill="currentColor"></path>
                </svg>
              </div>
              <div class="flex-1 p-2">
                @if ($elements['extra_text'] && filled($data['extra_text']))
                <p class="mb-4 text-lg font-medium leading-normal text-left">{{ $data['extra_text'] }}</p>
                @endif
                @if ($elements['note'] && filled($data['note']))
                <h3 class="font-bold text-left text-(--b-heading)">{{ $data['note'] }}</h3>
                @endif
              </div>
            </div>
          </div>
        </div>
      </div>
      @if ($elements['image_2'])
      <div class="w-full md:w-auto self-end p-8">
        @include('page-builder.partials.image', ['image' => $data['image_2'], 'class' => 'mx-auto transform hover:-translate-y-4 transition ease-in-out duration-1000 w-full', 'placeholderClass' => 'mx-auto transform hover:-translate-y-4 transition ease-in-out duration-1000 w-full aspect-[4/3]'])
      </div>
      @endif
    </div>
  </div>
</div>
