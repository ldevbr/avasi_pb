<div class="overflow-x-clip">
  <div class="container mx-auto px-4">
    @if ($elements['badge'] && filled($data['badge']))
    <h6 class="mb-11 text-5xl font-medium tracking-tight font-heading text-(--b-heading)">{{ $data['badge'] }}</h6>
    @endif
    <div class="relative overflow-hidden">
      <div class="whitespace-nowrap flex overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
        <div class="inline-block w-full h-full whitespace-normal snap-start shrink-0">
          <div class="relative flex flex-wrap">
            <div class="w-full md:w-1/3 p-2">
              <div class="h-full px-10 py-20 text-center bg-(--b-background) rounded-4xl">
                @if ($elements['image'])
                <div class="mb-6 mx-auto w-36 h-36 overflow-hidden rounded-full">
                  @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'w-full h-full object-cover', 'placeholderClass' => 'w-full h-full object-cover'])
                </div>
                @endif
                <h3 class="mb-2 text-2xl font-semibold tracking-tight font-heading text-(--b-heading)">{{ $data['title'] }}</h3>
                @if ($elements['items'] && filled($data['items']))
                @foreach ($data['items'] as $item)
                <p class="text-(--b-text) font-medium tracking-tight">{{ $item['text'] }}</p>
                @endforeach
                @endif
                </div>
            </div>
            <div class="w-full md:w-7/12 p-2">
              <div class="relative h-full px-10 py-20 text-center bg-(--b-background) rounded-4xl">
                <div class="flex flex-wrap -m-4">
                  <div class="w-auto p-4">
                    <svg width="56" height="56" viewbox="0 0 56 56" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <rect width="56" height="56" rx="28" fill="currentColor"></rect>
                      <path fill-rule="evenodd" clip-rule="evenodd" d="M23.5224 21H18.8895V26.7911H20.6268V31.9613L18 34.5881L22.0954 38.6836L25.5701 35.2089L26.4179 34.3611V21H23.5224ZM35.1045 21H30.4716V26.7911H32.2089V31.9613L29.5821 34.5881L33.6776 38.6836L37.1522 35.2089L38 34.3611V21H35.1045Z" fill="currentColor"></path>
                    </svg>
                  </div>
                  @if ($elements['subtitle'] && filled($data['subtitle']))
                  <div class="flex-1 p-4">
                    <p class="text-4xl font-semibold tracking-tight text-left">{{ $data['subtitle'] }}</p>
                  </div>
                  @endif
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="visibility-item inline-block w-full whitespace-normal snap-start shrink-0">
          <div class="relative flex flex-wrap">
            <div class="w-full md:w-1/3 p-2">
              <div class="h-full px-10 py-20 text-center bg-(--b-background) rounded-4xl">
                @if ($elements['image_2'])
                <div class="mb-6 mx-auto w-36 h-36 overflow-hidden rounded-full">
                  @include('page-builder.partials.image', ['image' => $data['image_2'], 'class' => 'w-full h-full object-cover', 'placeholderClass' => 'w-full h-full object-cover'])
                </div>
                @endif
                @if ($elements['extra_text'] && filled($data['extra_text']))
                <h3 class="mb-2 text-2xl font-semibold tracking-tight font-heading text-(--b-heading)">{{ $data['extra_text'] }}</h3>
                @endif
                @if ($elements['items_2'] && filled($data['items_2']))
                @foreach ($data['items_2'] as $item)
                <p class="text-(--b-text) font-medium tracking-tight">{{ $item['text'] }}</p>
                @endforeach
                @endif
                </div>
            </div>
            <div class="w-full md:w-7/12 p-2">
              <div class="relative h-full px-10 py-20 text-center bg-(--b-background) rounded-4xl">
                <div class="flex flex-wrap -m-4">
                  <div class="w-auto p-4">
                    <svg width="56" height="56" viewbox="0 0 56 56" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <rect width="56" height="56" rx="28" fill="currentColor"></rect>
                      <path fill-rule="evenodd" clip-rule="evenodd" d="M23.5224 21H18.8895V26.7911H20.6268V31.9613L18 34.5881L22.0954 38.6836L25.5701 35.2089L26.4179 34.3611V21H23.5224ZM35.1045 21H30.4716V26.7911H32.2089V31.9613L29.5821 34.5881L33.6776 38.6836L37.1522 35.2089L38 34.3611V21H35.1045Z" fill="currentColor"></path>
                    </svg>
                  </div>
                  @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
                  <div class="flex-1 p-4">
                    <p class="text-4xl font-semibold tracking-tight text-left">{{ $data['extra_text_2'] }}</p>
                  </div>
                  @endif
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="visibility-item inline-block w-full whitespace-normal snap-start shrink-0">
          <div class="relative flex flex-wrap">
            <div class="w-full md:w-1/3 p-2">
              <div class="h-full px-10 py-20 text-center bg-(--b-background) rounded-4xl">
                @if ($elements['image_3'])
                <div class="mb-6 mx-auto w-36 h-36 overflow-hidden rounded-full">
                  @include('page-builder.partials.image', ['image' => $data['image_3'], 'class' => 'w-full h-full object-cover', 'placeholderClass' => 'w-full h-full object-cover'])
                </div>
                @endif
                @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
                <h3 class="mb-2 text-2xl font-semibold tracking-tight font-heading text-(--b-heading)">{{ $data['extra_text_3'] }}</h3>
                @endif
                @if ($elements['items_3'] && filled($data['items_3']))
                @foreach ($data['items_3'] as $item)
                <p class="text-(--b-text) font-medium tracking-tight">{{ $item['text'] }}</p>
                @endforeach
                @endif
                </div>
            </div>
            <div class="w-full md:w-7/12 p-2">
              <div class="relative h-full px-10 py-20 text-center bg-(--b-background) rounded-4xl">
                <div class="flex flex-wrap -m-4">
                  <div class="w-auto p-4">
                    <svg width="56" height="56" viewbox="0 0 56 56" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <rect width="56" height="56" rx="28" fill="currentColor"></rect>
                      <path fill-rule="evenodd" clip-rule="evenodd" d="M23.5224 21H18.8895V26.7911H20.6268V31.9613L18 34.5881L22.0954 38.6836L25.5701 35.2089L26.4179 34.3611V21H23.5224ZM35.1045 21H30.4716V26.7911H32.2089V31.9613L29.5821 34.5881L33.6776 38.6836L37.1522 35.2089L38 34.3611V21H35.1045Z" fill="currentColor"></path>
                    </svg>
                  </div>
                  @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
                  <div class="flex-1 p-4">
                    <p class="text-4xl font-semibold tracking-tight text-left">{{ $data['extra_text_4'] }}</p>
                  </div>
                  @endif
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="absolute right-6 md:left-0 top-14 md:top-1/2 md:transform md:-translate-y-1/2 md:w-11/12 md:ml-6">
        <div class="relative">
          <span class="visibility-item absolute top-1/2 right-14 transform -translate-y-1/2 flex items-center justify-center w-12 h-16 bg-(--b-heading) rounded-lg focus:ring-4 focus:ring-(--b-background)/20 transition duration-200 text-(--b-background)">
            <svg width="18" height="18" viewbox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path fill-rule="evenodd" clip-rule="evenodd" d="M9 18L10.2915 16.7463L3.4452 9.9L18 9.9L18 8.1L3.4452 8.1L10.2726 1.2726L9 3.02789e-06L7.86805e-07 9L9 18Z" fill="white"></path>
            </svg>
          </span>
          <span class="absolute top-1/2 right-0 transform -translate-y-1/2 flex items-center justify-center w-12 h-16 bg-(--b-heading) rounded-lg focus:ring-4 focus:ring-(--b-background)/20 transition duration-200 text-(--b-background)">
            <svg width="18" height="18" viewbox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path fill-rule="evenodd" clip-rule="evenodd" d="M9 0L7.7085 1.2537L14.5548 8.1L0 8.1L0 9.9L14.5548 9.9L7.7274 16.7274L9 18L18 9L9 0Z" fill="white"></path>
            </svg>
          </span>
        </div>
      </div>
    </div>
  </div>
</div>
