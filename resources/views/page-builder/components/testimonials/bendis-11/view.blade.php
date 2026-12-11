<div class="relative overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="max-w-2xl mx-auto mb-16 text-center">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="text-(--b-accent) uppercase font-semibold tracking-widest">{{ $data['badge'] }}</span>
      @endif
      <h2 class="mt-4 mb-6 text-4xl font-bold font-heading text-(--b-accent)">{{ $data['title'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="text-lg text-(--b-text)">{{ $data['subtitle'] }}</p>
      @endif
    </div>
    <div class="flex flex-wrap items-center justify-around -m-4">
      @foreach ($data['testimonials'] as $item)
      <div class="w-full md:w-1/2 lg:w-1/3 p-4">
        <div class="px-10 py-10 bg-(--b-background)">
          <div class="mb-6">
            <svg class="text-(--b-accent) w-12 h-12" viewbox="0 0 51 39" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M28.5519 38V38.5H29.0519H47.0519H47.5519V38V20.7542V20.2823L47.0808 20.2551L41.0272 19.9051L49.4558 1.20546L49.7738 0.5H49H42.2987H42.017L41.871 0.740967L28.6243 22.6117L28.5519 22.7311V22.8708V38ZM0.5 38V38.5H1H19H19.5V38V20.7542V20.2826L19.0292 20.2551L13.053 19.9056L21.4818 1.20546L21.7998 0.5H21.026H14.3247H14.0438L13.8977 0.739855L0.573005 22.6106L0.5 22.7304V22.8708V38Z" stroke="currentColor"></path>
            </svg>
          </div>
          <p class="mb-10 text-base text-(--b-text) leading-relaxed">{{ $item['quote'] }}</p>
          <div class="flex items-center">
            @include('page-builder.partials.image', ['image' => $item['avatar'], 'class' => 'h-12 w-12 object-cover', 'placeholderClass' => 'h-12 w-12 object-cover size-10 rounded-full'])
            <div class="ml-6">
              <p class="text-lg font-semibold font-heading text-(--b-accent)">{{ $item['name'] }}</p>
              <p class="text-sm text-(--b-text)">{{ $item['role'] }}</p>
            </div>
          </div>
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
