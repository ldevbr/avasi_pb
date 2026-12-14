<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="pb-container max-w-sm">
      <div class="max-w-2xl mx-auto mb-20 text-center">
        @if ($elements['badge'] && filled($data['badge']))
        <span class="pb-eyebrow inline-flex items-center h-6 mb-4 px-2 text-(--b-accent) bg-(--b-heading)/10 rounded-full">{{ $data['badge'] }}</span>
        @endif
        <h1 class="pb-title text-(--b-heading)">{{ $data['title'] }}</h1>
      </div>
      <div class="flex flex-wrap">
        @foreach ($data['testimonials'] as $item)
        <div class="w-full md:w-1/2 lg:w-1/3">
          <div class="pb-card pt-10 px-6 sm:px-10 pb-14 bg-(--b-heading)/10 md:rounded-none">
            <div class="flex items-center justify-between mb-8 pb-8 border-b border-(--b-background)/20">
              <div>
                <span class="pb-heading block text-(--b-heading)">{{ $item['name'] }}</span>
                <span class="text-(--b-heading)/70">{{ $item['role'] }}</span>
              </div>
              <div>
                <span class="inline-block text-(--b-heading)/70 hover:text-(--b-background)/70 transition duration-200">
                  <svg width="32" height="32" viewbox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M29.947 7.99999C28.9204 8.46666 27.8137 8.77333 26.667 8.91999C27.8404 8.21333 28.747 7.09333 29.1737 5.74666C28.067 6.41333 26.8404 6.87999 25.547 7.14666C24.4937 6 23.0137 5.33333 21.3337 5.33333C18.2004 5.33333 15.6404 7.89333 15.6404 11.0533C15.6404 11.5067 15.6937 11.9467 15.787 12.36C11.0404 12.12 6.81371 9.83999 4.00038 6.38666C3.50704 7.22666 3.22704 8.21333 3.22704 9.25333C3.22704 11.24 4.22704 13 5.77371 14C4.82704 14 3.94704 13.7333 3.17371 13.3333V13.3733C3.17371 16.1467 5.14704 18.4667 7.76038 18.9867C6.92135 19.2163 6.0405 19.2482 5.18704 19.08C5.54919 20.2166 6.25843 21.2112 7.21507 21.9239C8.17171 22.6366 9.32764 23.0316 10.5204 23.0533C8.49855 24.6539 5.99237 25.5191 3.41371 25.5067C2.96038 25.5067 2.50704 25.48 2.05371 25.4267C4.58704 27.0533 7.60038 28 10.827 28C21.3337 28 27.107 19.28 27.107 11.72C27.107 11.4667 27.107 11.2267 27.0937 10.9733C28.2137 10.1733 29.1737 9.15999 29.947 7.99999Z" fill="currentColor"></path>
                  </svg>
                </span>
              </div>
            </div>
            <div>
              <p class="pb-quote text-(--b-heading)">{{ $item['quote'] }}</p>
            </div>
          </div>
        </div>
        @endforeach
        </div>
    </div>
  </div>
</div>
