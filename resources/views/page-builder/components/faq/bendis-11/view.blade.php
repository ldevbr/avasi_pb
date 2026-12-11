<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="max-w-2xl mx-auto text-center mb-10">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="text-(--b-accent) uppercase font-semibold tracking-widest">{{ $data['badge'] }}</span>
      @endif
      <h2 class="mt-4 mb-6 text-4xl font-bold font-heading text-(--b-accent)">{{ $data['title'] }}</h2>
    </div>
    @if ($elements['items'] && filled($data['items']))
    <div class="max-w-4xl mx-auto mb-12">
      <div class="flex flex-wrap -mx-2">
        @foreach ($data['items'] as $item)
        <div class="w-full md:w-1/3 lg:w-1/5 mb-6 lg:mb-0 px-2">
          <span class="w-full py-6 bg-(--b-accent)">
            <svg class="mx-auto mb-2 text-(--b-button-text) w-6 h-6" viewbox="0 0 29 26" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
              <path d="M14.5022 -0.043335L0.608398 12.7833L14.5022 25.61L28.3959 12.7833L14.5022 -0.043335ZM3.88281 12.7833L14.5022 2.97959L18.9933 7.12581L17.3559 8.63743L14.5022 6.00348L7.15826 12.7833L10.011 15.4179L8.37362 16.9296L3.88281 12.7833ZM18.5727 12.7833L14.5022 16.5422L10.4327 12.7833L14.5022 9.0264L18.5727 12.7833ZM10.011 18.4412L11.6484 16.9296L14.5022 19.5632L21.8471 12.7833L18.9933 10.1487L20.6307 8.63711L25.1215 12.7833L14.5022 22.5871L10.011 18.4412Z"></path>
            </svg>
            <p class="text-base uppercase font-semibold font-heading text-(--b-button-text)">{{ $item['text'] }}</p>
          </span>
        </div>
        @endforeach
        </div>
    </div>
    @endif
    @if ($elements['items_2'] && filled($data['items_2']))
    <div class="max-w-3xl mx-auto">
        <ul>
            @foreach ($data['items_2'] as $item)
            <li class="px-10 py-8 bg-(--b-background)">
              <x-pb::button :pb="$pb" :button="$item['button']" class="w-full flex justify-between items-center text-left font-heading text-(--b-accent) hover:text-(--b-accent)"><x-slot:after><span class="inline-block transform"><svg class="shrink-0 w-4 h-4" viewbox="0 0 16 12" fill="currentColor" xmlns="http://www.w3.org/2000/svg"><path d="M16 3.25L13.5 0.75L7.99997 6.25L2.49997 0.749999L-3.01679e-05 3.25L7.99997 11.25L16 3.25Z"></path></svg></span></x-slot:after></x-pb::button>
              <div class="overflow-hidden h-0 duration-500">
                  <p class="mt-4 pr-8 text-(--b-text) leading-loose">{{ $item['text'] }}</p>
              </div>
            </li>
            @endforeach
            </ul>
    </div>
    @endif
  </div>
</div>
