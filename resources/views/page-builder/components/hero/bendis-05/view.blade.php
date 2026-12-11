<div class="relative overflow-x-clip">
  <div class="relative bg-cover overflow-hidden">
    @if ($elements['background'] && ($backgroundUrl = $pb->image($data['background'])))
    <img src="{{ $backgroundUrl }}" alt="" class="absolute inset-0 size-full object-cover" aria-hidden="true">
    <div class="absolute inset-0 bg-(--b-background)/60" aria-hidden="true"></div>
    @endif
    <div class="relative max-w-4xl mb-20 mx-auto px-4 text-center">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="text-lg text-(--b-heading) font-semibold tracking-widest uppercase">{{ $data['badge'] }}</span>
      @endif
      <h2 class="mt-8 mb-8 text-(--b-heading) text-4xl lg:text-6xl font-bold uppercase">{{ $data['title'] }}</h2>
      @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-block w-full md:w-auto px-8 py-5 text-sm font-bold uppercase'])
    </div>
    @if ($elements['items'] && filled($data['items']))
    <div class="max-w-5xl px-4 mx-auto relative">
      <div class="flex flex-wrap -mx-5">
        @foreach ($data['items'] as $item)
        <div class="w-full md:w-1/3 px-5 mb-8 md:mb-0">
          <div class="flex">
            <div class="mr-8">
              <svg class="text-(--b-accent)" width="29" height="29" viewbox="0 0 29 29" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                <path d="M14.3377 0L0 14.1465L14.3377 28.293L28.6753 14.1465L14.3377 0ZM3.37903 14.1465L14.3377 3.33397L18.9723 7.90683L17.2826 9.57399L14.3377 6.66901L6.75913 14.1465L9.70301 17.0522L8.01332 18.7193L3.37903 14.1465ZM18.5382 14.1465L14.3377 18.2921L10.1382 14.1465L14.3377 10.003L18.5382 14.1465ZM9.70301 20.3865L11.3927 18.7193L14.3377 21.624L21.9173 14.1465L18.9723 11.2408L20.662 9.57364L25.2963 14.1465L14.3377 24.959L9.70301 20.3865Z"></path>
              </svg>
            </div>
            <div>
              <h3 class="text-lg text-(--b-heading) font-bold uppercase">{{ $item['title'] }}</h3>
              <p class="text-base text-(--b-heading)">{{ $item['text'] }}</p>
            </div>
          </div>
        </div>
        @endforeach
        </div>
    </div>
    @endif
  </div>
</div>
