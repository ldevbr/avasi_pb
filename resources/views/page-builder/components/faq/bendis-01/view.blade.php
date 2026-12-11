<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="max-w-2xl mx-auto text-center mb-8">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="text-(--b-accent) uppercase font-semibold tracking-widest">{{ $data['badge'] }}</span>
      @endif
      <h2 class="mt-4 mb-6 text-4xl font-bold font-heading text-(--b-accent)">{{ $data['title'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="text-lg text-(--b-text)">{{ $data['subtitle'] }}</p>
      @endif
    </div>
    <div class="max-w-max mb-6 md:mb-14 mx-auto text-center flex flex-wrap justify-around flex-row">
      @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-block w-full md:w-auto mb-2 md:mb-0 py-2 px-8 leading-8 font-semibold'])
      @if ($elements['secondary_button'])
      @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary inline-block w-full md:w-auto mb-2 md:mb-0 py-2 px-8 leading-8 font-medium'])
      @endif
      @if ($elements['link'])
      @include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'pb-btn-secondary inline-block w-full md:w-auto mb-2 md:mb-0 py-2 px-8 leading-8 font-medium'])
      @endif
      @if ($elements['link_2'])
      @include('page-builder.partials.button', ['button' => $data['link_2'], 'class' => 'pb-btn-secondary inline-block w-full md:w-auto py-2 px-8 leading-8 font-medium'])
      @endif
    </div>
    @if ($elements['items'] && filled($data['items']))
    <div class="max-w-3xl mx-auto">
      <ul>
        @foreach ($data['items'] as $item)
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
