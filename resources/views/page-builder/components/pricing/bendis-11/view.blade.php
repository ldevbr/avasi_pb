<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap items-center items-end justify-center mb-8 -mx-4">
      <div class="w-full lg:w-1/2 px-4 mb-4 lg:mb-0">
        <h2 class="max-w-md text-4xl font-bold font-heading text-(--b-accent)">{{ $data['title'] }}</h2>
      </div>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <div class="w-full lg:w-1/2 px-4">
        <div class="lg:ml-auto max-w-md">
          <p class="text-base text-(--b-text) leading-relaxed">{{ $data['subtitle'] }}</p>
        </div>
      </div>
      @endif
    </div>
    @foreach ($data['plans'] as $item)
    <div class="p-6 lg:py-12 lg:px-16 mb-2 bg-(--b-background)">
      <div class="flex flex-wrap items-center -mx-4">
        <div class="w-full lg:w-1/5 px-4 mb-10 lg:mb-0">
          <h3 class="text-3xl font-bold font-heading text-(--b-accent)">{{ $item['name'] }}</h3>
        </div>
        <div class="w-full md:w-1/2 lg:w-2/5 px-4 mb-10 lg:mb-0">
          <ul class="text-base md:border-r border-(--b-text)/20">
            @foreach ($pb->lines($item['features']) as $line)
            <li class="flex items-center mb-6">
              <svg class="mr-4 h-5 w-5 text-(--b-accent)" viewbox="0 0 20 15" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                <path fill-rule="evenodd" clip-rule="evenodd" d="M6.775 10.9984L17.975 0L20 1.98854L6.775 15L0 8.37152L2.05 6.35843L6.775 10.9984Z"></path>
              </svg>
              <p class="text-(--b-accent)">{{ $line }}</p>
            </li>
            @endforeach
            </ul>
        </div>
        <div class="w-full md:w-1/2 lg:w-1/5 px-4 mb-10 lg:mb-0">
          <div class="flex justify-center mb-2">
            <span class="inline-block text-4xl font-semibold text-(--b-accent)">{{ $item['price'] }}</span>
          </div>
          <p class="text-center text-sm text-(--b-accent)">{{ $item['period'] }}</p>
        </div>
        <div class="w-full lg:w-1/5 px-4 text-center lg:text-right">@include('page-builder.partials.button', ['button' => $item['button'], 'class' => 'pb-btn block lg:inline-block py-5 lg:px-12 text-sm text-center uppercase font-bold'])</div>
      </div>
    </div>
    @endforeach
    </div>
</div>
