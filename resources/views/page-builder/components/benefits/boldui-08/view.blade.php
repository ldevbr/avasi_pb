<div class="relative overflow-hidden overflow-x-clip">
  @if ($elements['image'])
  @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'absolute top-0 right-0 -mr-64 -mt-20 md:w-2/3 clip-path transform -rotate-45', 'placeholderClass' => 'absolute top-0 right-0 -mr-64 -mt-20 md:w-2/3 clip-path transform -rotate-45 aspect-[4/3]'])
  @endif
  @if ($elements['image_2'])
  <div class="hidden lg:block absolute bottom-0 right-0 h-128 clip-path-2 transform rotate-45">
    @include('page-builder.partials.image', ['image' => $data['image_2'], 'class' => 'w-full h-full transform -rotate-45', 'placeholderClass' => 'w-full h-full transform -rotate-45'])
  </div>
  @endif
  <div class="relative container mx-auto px-4">
    <div class="w-full md:w-2/3 lg:w-1/2">
      <ul>
        <li class="mb-20">
          <div class="relative">
          </div>
          <div class="flex ml-20">
            <span class="inline-block mr-6">
              <svg width="28" height="22" viewbox="0 0 28 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path fill-rule="evenodd" clip-rule="evenodd" d="M26.2726 1.62348C25.1609 0.641537 23.4509 0.733345 22.4564 1.83105L10.1793 15.3827L4.79461 9.99394C3.7476 8.94414 2.03761 8.93217 0.974424 9.96999C-0.084719 11.0038 -0.100889 12.6963 0.950169 13.7421L8.35608 21.1506C8.86544 21.6575 9.55672 21.9449 10.2803 21.9449C10.3005 21.9449 10.3248 21.9449 10.345 21.9449C11.0888 21.9289 11.7963 21.6056 12.2935 21.0548L26.4868 5.39158C27.4773 4.29388 27.3843 2.60542 26.2726 1.62348Z" fill="currentColor"></path>
              </svg>
            </span>
            <div>
              <h3 class="mb-4 text-xl text-(--b-heading) font-heading">{{ $data['title'] }}</h3>
              @if ($elements['subtitle'] && filled($data['subtitle']))
              <p class="text-lg text-(--b-text)">{{ $data['subtitle'] }}</p>
              @endif
            </div>
          </div>
        </li>
        <li class="mb-20">
          <div class="relative">
          </div>
          <div class="flex ml-20">
            <span class="inline-block mr-6">
              <svg width="28" height="22" viewbox="0 0 28 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path fill-rule="evenodd" clip-rule="evenodd" d="M26.2726 1.62348C25.1609 0.641537 23.4509 0.733345 22.4564 1.83105L10.1793 15.3827L4.79461 9.99394C3.7476 8.94414 2.03761 8.93217 0.974424 9.96999C-0.084719 11.0038 -0.100889 12.6963 0.950169 13.7421L8.35608 21.1506C8.86544 21.6575 9.55672 21.9449 10.2803 21.9449C10.3005 21.9449 10.3248 21.9449 10.345 21.9449C11.0888 21.9289 11.7963 21.6056 12.2935 21.0548L26.4868 5.39158C27.4773 4.29388 27.3843 2.60542 26.2726 1.62348Z" fill="currentColor"></path>
              </svg>
            </span>
            <div>
              @if ($elements['extra_text'] && filled($data['extra_text']))
              <h3 class="mb-4 text-xl text-(--b-heading) font-heading">{{ $data['extra_text'] }}</h3>
              @endif
              @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
              <p class="text-lg text-(--b-text)">{{ $data['extra_text_2'] }}</p>
              @endif
            </div>
          </div>
        </li>
        <li class="mb-20">
          <div class="relative">
          </div>
          <div class="flex ml-20">
            <span class="inline-block mr-6">
              <svg width="28" height="22" viewbox="0 0 28 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path fill-rule="evenodd" clip-rule="evenodd" d="M26.2726 1.62348C25.1609 0.641537 23.4509 0.733345 22.4564 1.83105L10.1793 15.3827L4.79461 9.99394C3.7476 8.94414 2.03761 8.93217 0.974424 9.96999C-0.084719 11.0038 -0.100889 12.6963 0.950169 13.7421L8.35608 21.1506C8.86544 21.6575 9.55672 21.9449 10.2803 21.9449C10.3005 21.9449 10.3248 21.9449 10.345 21.9449C11.0888 21.9289 11.7963 21.6056 12.2935 21.0548L26.4868 5.39158C27.4773 4.29388 27.3843 2.60542 26.2726 1.62348Z" fill="currentColor"></path>
              </svg>
            </span>
            <div>
              @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
              <h3 class="mb-4 text-xl text-(--b-heading) font-heading">{{ $data['extra_text_3'] }}</h3>
              @endif
              @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
              <p class="text-lg text-(--b-text)">{{ $data['extra_text_4'] }}</p>
              @endif
            </div>
          </div>
        </li>
      </ul>
    </div>
  </div>
</div>
