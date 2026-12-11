<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="max-w-2xl mx-auto text-center mb-12">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="text-sm text-(--b-background) uppercase">{{ $data['badge'] }}</span>
      @endif
      <h2 class="mt-2 mb-4 text-4xl lg:text-5xl font-bold font-heading text-(--b-heading)">{{ $data['title'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="text-lg text-(--b-text) leading-loose">{{ $data['subtitle'] }}</p>
      @endif
    </div>
    <div class="text-center mb-2 md:mb-8">
      @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary text-lg pb-2 mb-2 md:mb-0 mr-4 lg:mr-12 border-b-4'])
      @if ($elements['secondary_button'])
      @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'text-lg pb-2 mb-2 md:mb-0 mr-4 lg:mr-12 border-b-4 border-transparent hover:border-(--b-text)/20'])
      @endif
      @if ($elements['link'])
      @include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'text-lg pb-2 mb-2 md:mb-0 mr-4 lg:mr-12 border-b-4 border-transparent hover:border-(--b-text)/20'])
      @endif
      @if ($elements['link_2'])
      @include('page-builder.partials.button', ['button' => $data['link_2'], 'class' => 'text-lg pb-2 border-b-4 border-transparent hover:border-(--b-text)/20'])
      @endif
    </div>
    @if ($elements['items'] && filled($data['items']))
    <div class="max-w-2xl mx-auto">
      <ul>
        @foreach ($data['items'] as $item)
        <li class="px-6 py-8 border-b border-(--b-text)/20">
          <x-pb::button :pb="$pb" :button="$item['button']" class="w-full flex justify-between items-center text-left font-bold font-heading"><x-slot:after><span class="inline-block transform"><svg class="shrink-0 w-4 h-4 ml-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewbox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg></span></x-slot:after></x-pb::button>
          <div class="overflow-hidden h-0 duration-500">
              <p class="mt-2 text-lg text-(--b-text) leading-loose">{{ $item['text'] }}</p>
          </div>
        </li>
        @endforeach
        </ul>
    </div>
    @endif
  </div>
</div>
