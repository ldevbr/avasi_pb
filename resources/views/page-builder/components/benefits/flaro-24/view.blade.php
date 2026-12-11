<div class="overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap xl:items-center -m-8">
      @if ($elements['image'])
      <div class="w-full md:w-1/2 p-8">
        @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'mx-auto transform hover:translate-y-3 transition ease-in-out duration-1000 w-full', 'placeholderClass' => 'mx-auto transform hover:translate-y-3 transition ease-in-out duration-1000 w-full aspect-[4/3]'])
      </div>
      @endif
      <div class="w-full md:w-1/2 p-8">
        <div class="md:max-w-xl">
          @if ($elements['badge'] && filled($data['badge']))
          <p class="mb-7 text-sm text-(--b-text) font-semibold uppercase tracking-px">{{ $data['badge'] }}</p>
          @endif
          <h2 class="mb-32 text-6xl md:text-7xl font-bold font-heading tracking-px-n leading-tight text-(--b-heading)">{{ $data['title'] }}</h2>
          <div class="flex flex-wrap mb-5 -m-8">
            @foreach ($data['benefits'] as $item)
            <div class="w-full md:w-1/2 p-8">
              <div class="md:max-w-xs">
                <div class="flex flex-wrap -m-2">
                  <div class="w-auto p-2">
                    <svg class="mt-1" width="24" height="24" viewbox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M9 3V5M15 3V5M9 19V21M15 19V21M5 9H3M5 15H3M21 9H19M21 15H19M7 19H17C18.1046 19 19 18.1046 19 17V7C19 5.89543 18.1046 5 17 5H7C5.89543 5 5 5.89543 5 7V17C5 18.1046 5.89543 19 7 19ZM9 9H15V15H9V9Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                  </div>
                  <div class="flex-1 p-2">
                    <h3 class="mb-2 text-xl font-semibold leading-normal text-(--b-heading)">{{ $item['title'] }}</h3>
                    <p class="text-(--b-text) font-medium leading-relaxed">{{ $item['text'] }}</p>
                  </div>
                </div>
              </div>
            </div>
            @endforeach
            </div>
          <div class="md:inline-block">
            @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn py-4 px-6 w-full font-semibold border shadow-2xl ease-in-out'])
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
