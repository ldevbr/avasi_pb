<div class="relative overflow-x-clip">
  <div class="pb-container">
    <div class="max-w-2xl mx-auto text-center mb-12">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="pb-eyebrow text-(--b-accent)">{{ $data['badge'] }}</span>
      @endif
      <h2 class="pb-title mt-8 mb-10 text-(--b-heading)">{{ $data['title'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="pb-lead text-(--b-text)">{{ $data['subtitle'] }}</p>
      @endif
    </div>
    <div class="max-w-max mb-6 md:mb-14 mx-auto text-center md:border-b">
      @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary mb-2 md:mb-0 mr-4'])
      @if ($elements['secondary_button'])
      @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-link pb-4 mb-2 md:mb-0 mr-4 border-b-2 border-transparent'])
      @endif
      @if ($elements['link'])
      @include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'pb-link pb-4 mb-2 md:mb-0 mr-4 border-b-2 border-transparent'])
      @endif
      @if ($elements['link_2'])
      @include('page-builder.partials.button', ['button' => $data['link_2'], 'class' => 'pb-link pb-4 border-b-2 border-transparent'])
      @endif
    </div>
    @if ($elements['items'] && filled($data['items']))
    <div class="max-w-3xl mx-auto">
      <ul>
        @foreach ($data['items'] as $item)
        <li class="px-6 py-8 border-b">
          <x-pb::button :pb="$pb" :button="$item['button']" class="pb-link w-full flex justify-between items-center text-left"><x-slot:after><span class="inline-block text-(--b-text) transform"><svg class="shrink-0" width="20" height="20" viewbox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" clip-rule="evenodd" d="M0.75 10C0.75 15.108 4.891 19.25 10 19.25C15.108 19.25 19.25 15.108 19.25 10C19.25 4.892 15.108 0.75 10 0.75C4.891 0.75 0.75 4.892 0.75 10Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path><path d="M6.52881 8.55774L9.99981 12.0437L13.4708 8.55774" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path></svg></span></x-slot:after></x-pb::button>
          <div class="duration-500">
              <p class="mt-4 text-(--b-text)">{{ $item['text'] }}</p>
          </div>
        </li>
        @endforeach
        </ul>
    </div>
    @endif
  </div>
</div>
