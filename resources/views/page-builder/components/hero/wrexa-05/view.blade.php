<div class="relative overflow-x-clip">
  <div class="relative overflow-hidden">
    @if ($elements['images'] && filled($data['images']))
    @foreach ($data['images'] as $item)
    @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'hidden md:block absolute bottom-0 right-0 -mb-12 h-full w-1/2 pl-10 object-cover', 'placeholderClass' => 'hidden md:block absolute bottom-0 right-0 -mb-12 h-full w-1/2 pl-10 object-cover'])
    @endforeach
    @endif
    <div class="container px-4 mx-auto">
      <div class="pt-28 pb-32">
        <div class="sm:ml-8 lg:ml-12">
          <div class="max-w-md 3xl:max-w-xl relative">
            <div class="absolute bottom-0 right-1/2 -mb-12 -mr-10">
              <svg width="181" height="91" viewbox="0 0 181 91" fill="none" xmlns="http://www.w3.org/2000/svg">
                <mask fill="white">
                  <path d="M181 0.5C181 24.5021 171.465 47.5211 154.493 64.4932C137.521 81.4652 114.502 91 90.5 91C66.4979 91 43.4789 81.4652 26.5068 64.4932C9.5348 47.5211 3.62422e-06 24.5021 0 0.500015L36.4575 0.500008C36.4575 14.833 42.1512 28.5789 52.2862 38.7138C62.4211 48.8488 76.167 54.5425 90.5 54.5425C104.833 54.5425 118.579 48.8488 128.714 38.7138C138.849 28.5789 144.543 14.833 144.543 0.5L181 0.5Z"></path>
                </mask>
                <path d="M181 0.5C181 24.5021 171.465 47.5211 154.493 64.4932C137.521 81.4652 114.502 91 90.5 91C66.4979 91 43.4789 81.4652 26.5068 64.4932C9.5348 47.5211 3.62422e-06 24.5021 0 0.500015L36.4575 0.500008C36.4575 14.833 42.1512 28.5789 52.2862 38.7138C62.4211 48.8488 76.167 54.5425 90.5 54.5425C104.833 54.5425 118.579 48.8488 128.714 38.7138C138.849 28.5789 144.543 14.833 144.543 0.5L181 0.5Z" stroke="currentColor" stroke-width="2" mask="url(#path-1-inside-1_1312_11273)"></path>
              </svg>
            </div>
            <h1 class="text-5xl sm:text-6xl lg:text-7xl 3xl:text-8xl text-(--b-heading) mb-32 sm:mb-52 relative">{{ $data['title'] }}</h1>
          </div>
          @if ($elements['items'] && filled($data['items']))
          <div class="2xl:flex mb-18 items-center">
            @foreach ($data['items'] as $item)
            <div class="flex mb-4 2xl:mb-0 2xl:mr-12 items-center">
              <svg width="28" height="28" viewbox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                <circle opacity="0.1" cx="14" cy="14" r="14" fill="currentColor"></circle>
                <path d="M18.9173 11.914L18.1189 11.086C18.0927 11.0587 18.0616 11.0371 18.0274 11.0223C17.9931 11.0076 17.9564 11 17.9193 11C17.8822 11 17.8455 11.0076 17.8113 11.0223C17.777 11.0371 17.7459 11.0587 17.7197 11.086L13.6372 15.5552L11.2971 13.1275C11.2435 13.0719 11.1708 13.0407 11.0949 13.0407C11.0191 13.0407 10.9463 13.0719 10.8927 13.1275L10.0837 13.9671C10.0301 14.0227 10 14.0981 10 14.1768C10 14.2554 10.0301 14.3308 10.0837 14.3865L13.4119 17.9178C13.4426 17.949 13.48 17.9724 13.5209 17.9861C13.5619 17.9997 13.6054 18.0033 13.6479 17.9965C13.6917 18.0044 13.7367 18.0014 13.7791 17.9877C13.8216 17.974 13.8603 17.9501 13.892 17.9178L18.9173 12.3281C18.9703 12.2732 19.0001 12.1987 19.0001 12.121C19.0001 12.0434 18.9703 11.9689 18.9173 11.9139V11.914Z" fill="currentColor"></path>
              </svg>
              <span class="ml-4 text-(--b-text) font-light">{{ $item['text'] }}</span>
            </div>
            @endforeach
            </div>
          @endif
          @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-block w-full sm:w-auto px-7 py-4 text-center font-medium'])
        </div>
      </div>
    </div>
    </div>
</div>
