<div class="overflow-x-clip">
  <div class="skew skew-top mr-for-radius">
    <svg class="h-8 md:h-12 lg:h-20 w-full text-(--b-accent)" viewbox="0 0 10 10" preserveaspectratio="none">
      <polygon fill="currentColor" points="0 0 10 10 0 10"></polygon>
    </svg>
  </div>
  <div class="skew skew-top ml-for-radius">
    <svg class="h-8 md:h-12 lg:h-20 w-full text-(--b-accent)" viewbox="0 0 10 10" preserveaspectratio="none">
      <polygon fill="currentColor" points="0 10 10 0 10 10"></polygon>
    </svg>
  </div>
  <div class="py-20 bg-(--b-accent) radius-for-skewed">
    <div class="border-b border-(--b-button-text)/20">
      <div class="mb-16 max-w-xl mx-auto px-4 text-center">
        @if ($elements['badge'] && filled($data['badge']))
        <span class="text-(--b-button-text) font-bold">{{ $data['badge'] }}</span>
        @endif
        <h2 class="text-(--b-button-text) text-4xl lg:text-5xl font-bold">{{ $data['title'] }}</h2>
      </div>
      <div class="max-w-3xl mx-auto">
        <div class="flex flex-wrap px-4 text-center lg:-mx-4 lg:space-x-4 text-base lg:text-xl">
          @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary px-4 py-4 w-full md:w-1/2 lg:w-auto font-bold border-b-2'])
          @if ($elements['secondary_button'])
          @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'px-4 py-4 w-full md:w-1/2 lg:w-auto font-bold text-(--b-accent) hover:text-(--b-accent) border-b-2 border-transparent hover:border-(--b-accent) transition duration-150'])
          @endif
          @if ($elements['link'])
          @include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'px-4 py-4 w-full md:w-1/2 lg:w-auto font-bold text-(--b-accent) hover:text-(--b-accent) border-b-2 border-transparent hover:border-(--b-accent) transition duration-150'])
          @endif
          @if ($elements['link_2'])
          @include('page-builder.partials.button', ['button' => $data['link_2'], 'class' => 'px-4 py-4 w-full md:w-1/2 lg:w-auto font-bold text-(--b-accent) hover:text-(--b-accent) border-b-2 border-transparent hover:border-(--b-accent) transition duration-150'])
          @endif
        </div>
      </div>
    </div>
    @if ($elements['items'] && filled($data['items']))
    <div class="container mx-auto px-4">
      <div class="max-w-3xl mx-auto">
        <ul>
          @foreach ($data['items'] as $item)
          <li class="py-12 pr-4 border-b border-(--b-button-text)/20">
            <x-pb::button :pb="$pb" :button="$item['button']" class="w-full flex justify-between items-center text-left font-bold font-heading text-(--b-heading) hover:text-(--b-text)"><x-slot:after><span class="inline-block transform"><svg class="w-4 h-4 text-(--b-accent)" xmlns="http://www.w3.org/2000/svg" fill="none" viewbox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path></svg></span></x-slot:after></x-pb::button>
            <div class="overflow-hidden h-0 duration-500">
                <p class="mt-4 pr-4 text-(--b-button-text) font-normal leading-loose">{{ $item['text'] }}</p>
            </div>
            </li>
          @endforeach
          </ul>
      </div>
    </div>
    @endif
  </div>
  <div class="skew skew-bottom mr-for-radius">
    <svg class="h-8 md:h-12 lg:h-20 w-full text-(--b-accent)" viewbox="0 0 10 10" preserveaspectratio="none">
      <polygon fill="currentColor" points="0 0 10 0 0 10"></polygon>
    </svg>
  </div>
  <div class="skew skew-bottom ml-for-radius">
    <svg class="h-8 md:h-12 lg:h-20 w-full text-(--b-accent)" viewbox="0 0 10 10" preserveaspectratio="none">
      <polygon fill="currentColor" points="0 0 10 0 10 10"></polygon>
    </svg>
  </div>
</div>
