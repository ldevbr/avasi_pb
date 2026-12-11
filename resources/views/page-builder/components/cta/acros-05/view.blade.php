<div class="relative overflow-x-clip">
  <div class="relative container px-4 mx-auto">
    @if ($elements['image'])
    @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'absolute top-0 left-0 w-full', 'placeholderClass' => 'absolute top-0 left-0 w-full aspect-[4/3]'])
    @endif
    <div class="max-w-3xl mx-auto mb-12 text-center">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="text-sm font-semibold uppercase">{{ $data['badge'] }}</span>
      @endif
      <h1 class="font-heading text-3xl sm:text-4xl mt-2 mb-6 text-(--b-heading)">{{ $data['title'] }}</h1>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="max-w-2xl mx-auto text-lg leading-8">{{ $data['subtitle'] }}</p>
      @endif
    </div>
    <div class="relative w-full">
      <span class="absolute top-1/2 left-1/2 transform -translate-y-1/2 -translate-x-1/2 group flex items-center justify-center w-24 h-24 rounded-full overflow-hidden">
        <span class="relative">
          <svg width="17" height="21" viewbox="0 0 17 21" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path fill-rule="evenodd" clip-rule="evenodd" d="M15.1336 12.2449C13.1896 14.3409 7.89891 17.8875 5.19224 19.0262C4.76024 19.2075 3.65891 19.5915 3.42158 19.5969C2.91758 19.6129 2.43224 19.3302 2.19758 18.8769C2.10691 18.7009 1.84024 17.5515 1.75491 17.0395C1.50158 15.4822 1.37091 13.0635 1.37358 10.6315C1.37091 8.07955 1.51224 5.54621 1.79491 4.00488C1.86958 3.58888 2.08824 2.63155 2.15224 2.47688C2.27224 2.18888 2.49091 1.96221 2.75491 1.82088C2.95758 1.71155 3.18958 1.65288 3.42158 1.66088C3.65891 1.66621 4.62424 2.00488 4.95491 2.13555C7.56291 3.14888 13.0802 6.82355 15.1069 8.98355C15.2882 9.17821 15.7869 9.70088 15.8696 9.80755C16.0589 10.0475 16.1522 10.3382 16.1522 10.6315C16.1522 10.9035 16.0696 11.1809 15.8989 11.4129C15.8109 11.5329 15.3016 12.0662 15.1336 12.2449Z" fill="white" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
          </svg>
        </span>
      </span>
      @if ($elements['image_2'])
      @include('page-builder.partials.image', ['image' => $data['image_2'], 'class' => 'block h-100 w-full rounded-sm object-cover object-top', 'placeholderClass' => 'block h-100 w-full rounded-sm object-cover object-top'])
      @endif
    </div>
  </div>
</div>
