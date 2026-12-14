<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="max-w-2xl mx-auto text-center mb-12">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="pb-eyebrow text-(--b-heading)">{{ $data['badge'] }}</span>
      @endif
      <h2 class="pb-title mt-2 mb-4 text-(--b-heading)">{{ $data['title'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="pb-lead text-(--b-text)">{{ $data['subtitle'] }}</p>
      @endif
    </div>
    <div class="text-center mb-2 md:mb-8">
      @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary mb-2 md:mb-0 mr-4 lg:mr-12'])
      @if ($elements['secondary_button'])
      @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-link pb-2 mb-2 md:mb-0 mr-4 lg:mr-12 border-b-4 border-transparent'])
      @endif
      @if ($elements['link'])
      @include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'pb-link pb-2 mb-2 md:mb-0 mr-4 lg:mr-12 border-b-4 border-transparent'])
      @endif
      @if ($elements['link_2'])
      @include('page-builder.partials.button', ['button' => $data['link_2'], 'class' => 'pb-link pb-2 border-b-4 border-transparent'])
      @endif
    </div>
    @if ($elements['items'] && filled($data['items']))
    <div class="max-w-2xl mx-auto">
      <ul>
        @foreach ($data['items'] as $item)
        <li class="px-6 py-8 border-b border-(--b-text)/20">
          <x-pb::button :pb="$pb" :button="$item['button']" class="pb-link w-full flex justify-between items-center text-left"><x-slot:after><span class="inline-block transform"><svg class="shrink-0 w-4 h-4 ml-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewbox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg></span></x-slot:after></x-pb::button>
          <div class="duration-500">
              <p class="mt-2 text-(--b-text)">{{ $item['text'] }}</p>
          </div>
        </li>
        @endforeach
        </ul>
    </div>
    @endif
  </div>
</div>
