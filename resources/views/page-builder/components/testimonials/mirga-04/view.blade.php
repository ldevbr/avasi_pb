<div class="overflow-hidden overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="flex flex-wrap -m-8">
      <div class="w-full md:w-1/3 p-8">
        <h6 class="mb-6 text-5xl font-medium font-heading text-(--b-heading)">{{ $data['title'] }}</h6>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="mb-16 text-2xl text-(--b-text) font-semibold tracking-tight max-w-xs">{{ $data['subtitle'] }}</p>
        @endif
        @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary inline-flex justify-center items-center text-center h-20 p-5 font-semibold tracking-tight text-2xl'])
      </div>
      <div class="w-full md:w-2/3 p-8">
        <div class="flex flex-wrap -m-3">
          <div class="w-full xl:w-1/2 p-3">
            <div class="px-10 py-14 bg-(--b-background) rounded-4xl">
              @if ($elements['extra_text'] && filled($data['extra_text']))
              <p class="mb-10 text-4xl font-semibold tracking-tight max-w-xs">{{ $data['extra_text'] }}</p>
              @endif
              <div class="flex flex-wrap items-end justify-between -m-4">
                @if ($elements['items'] && filled($data['items']))
                <div class="w-auto p-4">
                  @foreach ($data['items'] as $item)
                  <p class="mb-1 text-xl font-medium tracking-tight">{{ $item['text'] }}</p>
                  @endforeach
                  </div>
                @endif
                <div class="w-auto p-4">
                  <svg xmlns="http://www.w3.org/2000/svg" width="46" height="30" viewbox="0 0 46 30" fill="none">
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M26.3542 0H45.5208V29.9479H33.5417V17.6979H26.3542V0ZM5.98959 0H0V18.6979H7.1875V29.9479H19.1667V0H5.98959Z" fill="currentColor"></path>
                  </svg>
                </div>
              </div>
            </div>
            <div class="hidden mt-6">
              <div class="px-10 py-14 bg-(--b-background) rounded-4xl">
                @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
                <p class="mb-10 text-4xl font-semibold tracking-tight max-w-xs">{{ $data['extra_text_2'] }}</p>
                @endif
                <div class="flex flex-wrap items-end justify-between -m-4">
                  @if ($elements['items_2'] && filled($data['items_2']))
                  <div class="w-auto p-4">
                    @foreach ($data['items_2'] as $item)
                    <p class="mb-1 text-xl font-medium tracking-tight">{{ $item['text'] }}</p>
                    @endforeach
                    </div>
                  @endif
                  <div class="w-auto p-4">
                    <svg xmlns="http://www.w3.org/2000/svg" width="46" height="30" viewbox="0 0 46 30" fill="none">
                      <path fill-rule="evenodd" clip-rule="evenodd" d="M26.3542 0H45.5208V29.9479H33.5417V17.6979H26.3542V0ZM5.98959 0H0V18.6979H7.1875V29.9479H19.1667V0H5.98959Z" fill="currentColor"></path>
                    </svg>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="w-full xl:w-1/2 p-3">
            @foreach ($data['testimonials'] as $item)
            <div class="mb-6 px-10 py-14 bg-(--b-background) rounded-4xl">
              <p class="mb-10 text-4xl font-semibold tracking-tight max-w-xs">{{ $item['quote'] }}</p>
              <div class="flex flex-wrap items-end justify-between -m-4">
                <div class="w-auto p-4">
                  <p class="mb-1 text-xl font-medium tracking-tight">{{ $item['name'] }}</p>
                  <p class="font-medium text-(--b-text) tracking-tight">{{ $item['role'] }}</p>
                </div>
                <div class="w-auto p-4">
                  <svg xmlns="http://www.w3.org/2000/svg" width="46" height="30" viewbox="0 0 46 30" fill="none">
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M26.3542 0H45.5208V29.9479H33.5417V17.6979H26.3542V0ZM5.98959 0H0V18.6979H7.1875V29.9479H19.1667V0H5.98959Z" fill="currentColor"></path>
                  </svg>
                </div>
              </div>
            </div>
            @endforeach
            <div class="hidden mt-6">
              <div class="px-10 py-14 bg-(--b-background) rounded-4xl">
                @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
                <p class="mb-10 text-4xl font-semibold tracking-tight max-w-xs">{{ $data['extra_text_3'] }}</p>
                @endif
                <div class="flex flex-wrap items-end justify-between -m-4">
                  @if ($elements['items_3'] && filled($data['items_3']))
                  <div class="w-auto p-4">
                    @foreach ($data['items_3'] as $item)
                    <p class="mb-1 text-xl font-medium tracking-tight">{{ $item['text'] }}</p>
                    @endforeach
                    </div>
                  @endif
                  <div class="w-auto p-4">
                    <svg xmlns="http://www.w3.org/2000/svg" width="46" height="30" viewbox="0 0 46 30" fill="none">
                      <path fill-rule="evenodd" clip-rule="evenodd" d="M26.3542 0H45.5208V29.9479H33.5417V17.6979H26.3542V0ZM5.98959 0H0V18.6979H7.1875V29.9479H19.1667V0H5.98959Z" fill="currentColor"></path>
                    </svg>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
