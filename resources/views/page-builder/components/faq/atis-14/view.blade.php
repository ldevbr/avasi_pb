<div class="overflow-x-clip">
  <div class="">
    <svg class="h-8 md:h-12 lg:h-20 w-full text-(--b-heading)" viewbox="0 0 10 10" preserveaspectratio="none">
      <polygon fill="currentColor" points="0 0 10 10 0 10"></polygon>
    </svg>
  </div>
  <div class="">
    <svg class="h-8 md:h-12 lg:h-20 w-full text-(--b-heading)" viewbox="0 0 10 10" preserveaspectratio="none">
      <polygon fill="currentColor" points="0 10 10 0 10 10"></polygon>
    </svg>
  </div>
  <div class="py-20 bg-(--b-background)">
    <div class="border-b border-(--b-text)/20">
      <div class="mb-16 max-w-xl mx-auto px-4 text-center">
        @if ($elements['badge'] && filled($data['badge']))
        <span class="pb-eyebrow text-(--b-accent)">{{ $data['badge'] }}</span>
        @endif
        <h2 class="pb-title text-(--b-heading)">{{ $data['title'] }}</h2>
      </div>
      <div class="max-w-3xl mx-auto">
        <div class="flex flex-wrap px-4 text-center lg:-mx-4 lg:space-x-4 text-base lg:text-xl">
          @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary w-full md:w-1/2 lg:w-auto outline-hidden'])
          @if ($elements['secondary_button'])
          @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-link px-4 py-4 w-full md:w-1/2 lg:w-auto border-b-2 border-transparent transition duration-150'])
          @endif
          @if ($elements['link'])
          @include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'pb-link px-4 py-4 w-full md:w-1/2 lg:w-auto border-b-2 border-transparent transition duration-150'])
          @endif
          @if ($elements['link_2'])
          @include('page-builder.partials.button', ['button' => $data['link_2'], 'class' => 'pb-link px-4 py-4 w-full md:w-1/2 lg:w-auto border-b-2 border-transparent transition duration-150'])
          @endif
        </div>
      </div>
    </div>
    @if ($elements['items'] && filled($data['items']))
    <div class="pb-container">
      <div class="max-w-3xl mx-auto">
        <ul>
          @foreach ($data['items'] as $item)
          <li class="py-12 pr-4 border-b border-(--b-text)/20">
            <x-pb::button :pb="$pb" :button="$item['button']" class="pb-link w-full flex justify-between items-center text-left"><x-slot:after><span class="inline-block transform"><svg class="w-4 h-4 text-(--b-accent)" xmlns="http://www.w3.org/2000/svg" fill="none" viewbox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path></svg></span></x-slot:after></x-pb::button>
            <div class="duration-500">
                <p class="mt-4 pr-4 text-(--b-text)">{{ $item['text'] }}</p>
            </div>
          </li>
          @endforeach
          </ul>
      </div>
    </div>
    @endif
  </div>
  <div class="">
    <svg class="h-8 md:h-12 lg:h-20 w-full text-(--b-heading)" viewbox="0 0 10 10" preserveaspectratio="none">
      <polygon fill="currentColor" points="0 0 10 0 0 10"></polygon>
    </svg>
  </div>
  <div class="">
    <svg class="h-8 md:h-12 lg:h-20 w-full text-(--b-heading)" viewbox="0 0 10 10" preserveaspectratio="none">
      <polygon fill="currentColor" points="0 0 10 0 10 10"></polygon>
    </svg>
  </div>
</div>
