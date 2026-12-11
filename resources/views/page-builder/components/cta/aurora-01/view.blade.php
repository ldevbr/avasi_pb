<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="relative border-b border-(--b-accent)/30 overflow-hidden">
      <div class="relative max-w-sm md:max-w-xl mx-auto text-center">
        @if ($elements['badge'] && filled($data['badge']))
        <span class="inline-flex items-center h-6 mb-4 px-2 text-sm font-medium text-(--b-button-text) bg-(--b-accent) rounded-full">{{ $data['badge'] }}</span>
        @endif
        <h1 class="font-heading tracking-tight text-4xl sm:text-5xl font-bold text-(--b-heading) mb-10">{{ $data['title'] }}</h1>
        <x-pb::button :pb="$pb" :button="$data['button']" class="pb-btn-secondary group relative flex sm:inline-flex items-center justify-center h-12 px-5 text-center text-base font-bold"><x-slot:after><span class="transform group-hover:translate-x-1 transition duration-200"><svg width="17" height="16" viewbox="0 0 17 16" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M4.5 8H12.8333M12.8333 8L8.83334 4M12.8333 8L8.83334 12" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path></svg></span></x-slot:after></x-pb::button>
      </div>
    </div>
  </div>
</div>
