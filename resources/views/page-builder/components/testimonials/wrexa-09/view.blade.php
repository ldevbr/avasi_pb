<div class="relative overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex items-center mb-18">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="font-heading text-xl">{{ $data['badge'] }}</span>
      @endif
      <div class="mx-4 rounded-full bg-(--b-surface) h-1 w-1"></div>
      @if ($elements['extra_text'] && filled($data['extra_text']))
      <span class="font-heading text-xl">{{ $data['extra_text'] }}</span>
      @endif
    </div>
    <div class="max-w-4xl mx-auto text-center mb-24 sm:mb-52">
      <h2 class="font-heading text-5xl sm:text-6xl text-(--b-heading)">{{ $data['title'] }}</h2>
    </div>
    <div class="flex flex-wrap -mx-4 3xl:-mx-20 mb-36">
      <div class="w-full lg:w-1/2 px-4 3xl:px-20 mb-36 lg:mb-0">
        <div class="relative pt-14 pb-20 px-8 sm:pl-14 sm:pr-24 bg-(--b-background) rounded-md">
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="max-w-lg font-light mb-6">{{ $data['subtitle'] }}</p>
          @endif
          <svg width="107" height="18" viewbox="0 0 107 18" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M18.6328 7.12501H11.8078L9.63284 0.375L7.45781 7.12501H0.632812L6.19782 11.085L4.06783 17.625L9.63284 13.575L15.1979 17.625L13.0678 11.085L18.6328 7.12501Z" fill="currentColor"></path>
            <path d="M40.7236 7.12501H33.8986L31.7237 0.375L29.5486 7.12501H22.7236L28.2886 11.085L26.1586 17.625L31.7237 13.575L37.2887 17.625L35.1586 11.085L40.7236 7.12501Z" fill="currentColor"></path>
            <path d="M62.8145 7.12501H55.9895L53.8145 0.375L51.6394 7.12501H44.8145L50.3795 11.085L48.2495 17.625L53.8145 13.575L59.3795 17.625L57.2494 11.085L62.8145 7.12501Z" fill="currentColor"></path>
            <path d="M84.9053 7.12501H78.0803L75.9053 0.375L73.7303 7.12501H66.9053L72.4703 11.085L70.3403 17.625L75.9053 13.575L81.4703 17.625L79.3403 11.085L84.9053 7.12501Z" fill="currentColor"></path>
            <path d="M106.996 7.12501H100.171L97.9961 0.375L95.8211 7.12501H88.9961L94.5611 11.085L92.4311 17.625L97.9961 13.575L103.561 17.625L101.431 11.085L106.996 7.12501Z" fill="currentColor"></path>
          </svg>
          <div class="absolute bottom-0 left-0 ml-8 sm:ml-14 -mb-16">
            @if ($elements['image'])
            <div class="shrink-0 relative mb-4">
              @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'w-12 h-12 rounded-full object-cover', 'placeholderClass' => 'w-12 h-12 rounded-full object-cover'])
            </div>
            @endif
            @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
            <div class="flex items-center">{{ $data['extra_text_2'] }}</div>
            @endif
          </div>
        </div>
      </div>
      <div class="w-full lg:w-1/2 px-4 3xl:px-20 lg:-mt-24">
        @foreach ($data['testimonials'] as $item)
        <div class="relative pt-14 pb-20 px-8 sm:pl-14 sm:pr-24 mb-36 bg-(--b-background) rounded-md">
          <p class="max-w-lg font-light mb-6">{{ $item['quote'] }}</p>
          <svg width="107" height="18" viewbox="0 0 107 18" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M18.6328 7.12501H11.8078L9.63284 0.375L7.45781 7.12501H0.632812L6.19782 11.085L4.06783 17.625L9.63284 13.575L15.1979 17.625L13.0678 11.085L18.6328 7.12501Z" fill="currentColor"></path>
            <path d="M40.7236 7.12501H33.8986L31.7237 0.375L29.5486 7.12501H22.7236L28.2886 11.085L26.1586 17.625L31.7237 13.575L37.2887 17.625L35.1586 11.085L40.7236 7.12501Z" fill="currentColor"></path>
            <path d="M62.8145 7.12501H55.9895L53.8145 0.375L51.6394 7.12501H44.8145L50.3795 11.085L48.2495 17.625L53.8145 13.575L59.3795 17.625L57.2494 11.085L62.8145 7.12501Z" fill="currentColor"></path>
            <path d="M84.9053 7.12501H78.0803L75.9053 0.375L73.7303 7.12501H66.9053L72.4703 11.085L70.3403 17.625L75.9053 13.575L81.4703 17.625L79.3403 11.085L84.9053 7.12501Z" fill="currentColor"></path>
            <path d="M106.996 7.12501H100.171L97.9961 0.375L95.8211 7.12501H88.9961L94.5611 11.085L92.4311 17.625L97.9961 13.575L103.561 17.625L101.431 11.085L106.996 7.12501Z" fill="currentColor"></path>
          </svg>
          <div class="absolute bottom-0 left-0 ml-8 sm:ml-14 -mb-16">
            <div class="shrink-0 relative mb-4">
              @include('page-builder.partials.image', ['image' => $item['avatar'], 'class' => 'w-12 h-12 rounded-full object-cover', 'placeholderClass' => 'w-12 h-12 rounded-full object-cover size-10'])
            </div>
            <div class="flex items-center">{{ $item['name'] }}</div>
          </div>
        </div>
        @endforeach
        </div>
    </div>
    <div class="text-center">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-block w-full sm:w-auto px-7 py-4 text-center font-medium'])</div>
  </div>
</div>
