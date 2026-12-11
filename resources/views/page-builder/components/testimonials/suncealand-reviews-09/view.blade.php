<div class="overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="max-w-7xl">
      <div class="inline-flex items-center px-5 py-2 bg-(--b-heading) rounded-full mb-12 text-(--b-background)">
        <span class="block w-2 h-2 mr-2 rounded-full bg-(--b-accent)"></span>
        @if ($elements['badge'] && filled($data['badge']))
        <span class="uppercase text-sm font-medium tracking-tight">{{ $data['badge'] }}</span>
        @endif
      </div>
      <div class="overflow-hidden">
        <div class="flex -mx-4 overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
            @foreach ($data['testimonials'] as $item)
            <div class="shrink-0 w-full px-4 snap-start">
                <p class="font-heading text-3xl sm:text-4xl md:text-5xl font-medium mb-16 text-(--b-heading)">{{ $item['quote'] }}</p>
            </div>
            @endforeach
            </div>
      </div>
      <div class="inline-block py-3 px-10 mb-5 bg-(--b-background) rounded-4xl">
        <div class="flex items-center justify-center">
          <span class="group relative inline-flex items-center h-18 mr-4 sm:mr-8">
            <span class="hidden text-(--b-background) group-hover:opacity-100 absolute bottom-full left-1/2 -translate-x-1/2 transition duration-300 transform group-hover:scale-100">
              <svg width="46" height="31" viewbox="0 0 46 31" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M19.9258 1.69293C21.5251 -0.228204 24.4749 -0.228203 26.0742 1.69293L44.3866 23.6909C46.5557 26.2965 44.7027 30.25 41.3124 30.25L4.68763 30.25C1.29725 30.25 -0.555695 26.2965 1.61343 23.6908L19.9258 1.69293Z" fill="currentColor"></path>
              </svg>
            </span>
            @if ($elements['image'])
            @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'w-12 h-12 rounded-full object-cover transform group-hover:scale-125 transition duration-300', 'placeholderClass' => 'w-12 h-12 rounded-full object-cover transform group-hover:scale-125 transition duration-300'])
            @endif
            <div class="min-w-max text-center absolute top-full left-1/2 mt-8 transform -translate-x-1/2">
                <h4 class="text-xl font-medium text-(--b-heading)">{{ $data['title'] }}</h4>
                @if ($elements['subtitle'] && filled($data['subtitle']))
                <span class="text-(--b-heading)">{{ $data['subtitle'] }}</span>
                @endif
            </div>
        </span>
          <span class="group relative inline-flex items-center h-18 mr-4 sm:mr-8">
            <span class="hidden text-(--b-background) group-hover:opacity-100 absolute bottom-full left-1/2 -translate-x-1/2 transition duration-300 transform group-hover:scale-100">
              <svg width="46" height="31" viewbox="0 0 46 31" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M19.9258 1.69293C21.5251 -0.228204 24.4749 -0.228203 26.0742 1.69293L44.3866 23.6909C46.5557 26.2965 44.7027 30.25 41.3124 30.25L4.68763 30.25C1.29725 30.25 -0.555695 26.2965 1.61343 23.6908L19.9258 1.69293Z" fill="currentColor"></path>
              </svg>
            </span>
          </span>
          <span class="group relative inline-flex items-center h-18 mr-4 sm:mr-8">
            <span class="hidden text-(--b-background) group-hover:opacity-100 absolute bottom-full left-1/2 -translate-x-1/2 transition duration-300 transform group-hover:scale-100">
              <svg width="46" height="31" viewbox="0 0 46 31" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M19.9258 1.69293C21.5251 -0.228204 24.4749 -0.228203 26.0742 1.69293L44.3866 23.6909C46.5557 26.2965 44.7027 30.25 41.3124 30.25L4.68763 30.25C1.29725 30.25 -0.555695 26.2965 1.61343 23.6908L19.9258 1.69293Z" fill="currentColor"></path>
              </svg>
            </span>
          </span>
          <span class="group relative inline-flex items-center h-18">
            <span class="hidden text-(--b-background) group-hover:opacity-100 absolute bottom-full left-1/2 -translate-x-1/2 transition duration-300 transform group-hover:scale-100">
              <svg width="46" height="31" viewbox="0 0 46 31" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M19.9258 1.69293C21.5251 -0.228204 24.4749 -0.228203 26.0742 1.69293L44.3866 23.6909C46.5557 26.2965 44.7027 30.25 41.3124 30.25L4.68763 30.25C1.29725 30.25 -0.555695 26.2965 1.61343 23.6908L19.9258 1.69293Z" fill="currentColor"></path>
              </svg>
            </span>
          </span>
        </div>
      </div>
    </div>
  </div>
</div>
