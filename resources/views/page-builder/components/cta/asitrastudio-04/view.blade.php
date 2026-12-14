<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="lg:max-w-3xl mx-auto text-center">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="pb-eyebrow block mb-4 text-(--b-heading)">{{ $data['badge'] }}</span>
      @endif
      <h1 class="pb-title text-(--b-heading) mb-8">{{ $data['title'] }}</h1>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <div class="max-w-xl mx-auto mb-10">
        <p class="pb-lead text-(--b-text)">{{ $data['subtitle'] }}</p>
      </div>
      @endif
      <x-pb::button :pb="$pb" :button="$data['button']" class="pb-btn group"><x-slot:after><span class="group-hover:rotate-45 transform transition duration-75"><svg width="10" height="11" viewbox="0 0 10 11" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M9 1.5L1 9.5" stroke="currentColor" stroke-width="1.3" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path><path d="M9 8.83571V1.5H1.66429" stroke="currentColor" stroke-width="1.3" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path></svg></span></x-slot:after></x-pb::button>
    </div>
  </div>
</div>
