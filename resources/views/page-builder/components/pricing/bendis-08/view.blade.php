<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap items-center -mx-4">
      <div class="relative w-full lg:w-auto lg:max-w-xs mr-auto px-4 mb-10 lg:mb-0">
        <div class="relative z-10">
          @if ($elements['badge'] && filled($data['badge']))
          <span class="text-(--b-accent) uppercase font-semibold tracking-widest">{{ $data['badge'] }}</span>
          @endif
          <h2 class="mt-4 mb-8 text-4xl font-bold font-heading text-(--b-accent)">{{ $data['title'] }}</h2>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="text-xl text-(--b-text)">{{ $data['subtitle'] }}</p>
          @endif
        </div>
        <span class="hidden lg:block lg:absolute bottom-0 left-0 -mb-14 -ml-14">
          <svg width="167" height="167" viewbox="0 0 167 167" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M83.5 167L167 167L83.5 83.5L83.5 167Z" fill="currentColor"></path>
            <path d="M3.97949e-06 83.5L83.5 83.5L7.62939e-06 -3.6499e-06L3.97949e-06 83.5Z" fill="currentColor"></path>
            <circle cx="41.75" cy="125.25" r="41.75" transform="rotate(90 41.75 125.25)" fill="currentColor"></circle>
          </svg>
        </span>
      </div>
      @foreach ($data['plans'] as $item)
      <div class="w-full md-w-1/2 lg:w-2/6 px-4 mb-6 md:mb-0">
        <div class="relative pt-12 pb-10 px-10 bg-(--b-accent) lg:text-center">
          <span class="absolute top-0 left-0 w-1/2 py-2 bg-(--b-accent) clip-path-right-badge text-center text-sm leading-8 font-medium uppercase text-(--b-button-text) tracking-widest">{{ $item['name'] }}</span>
          <div class="flex lg:justify-center mt-8 mb-8">
            <span class="self-end inline-block text-6xl font-semibold text-(--b-button-text)">{{ $item['price'] }}</span>
            <p class="self-start text-4xl font-semibold font-heading text-(--b-button-text)">{{ $item['text'] }}</p>
            <span class="self-end inline-block ml-6 text-sm text-(--b-button-text)">{{ $item['period'] }}</span>
          </div>
          <ul class="mb-6 text-left">
            @foreach ($pb->lines($item['features']) as $line)
            <li class="flex items-center mb-4">
              <svg class="mr-4 h-5 w-5 text-(--b-button-text)" viewbox="0 0 20 15" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                <path fill-rule="evenodd" clip-rule="evenodd" d="M6.775 10.9984L17.975 0L20 1.98854L6.775 15L0 8.37152L2.05 6.35843L6.775 10.9984Z"></path>
              </svg>
              <p class="text-(--b-button-text)">{{ $line }}</p>
            </li>
            @endforeach
            </ul>
          @include('page-builder.partials.button', ['button' => $item['button'], 'class' => 'pb-btn block py-5 text-sm text-center uppercase font-bold'])
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
