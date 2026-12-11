<div class="overflow-x-clip">
  <div class="mx-6 sm:pb-96 from-(--b-accent) via-(--b-accent) to-(--b-accent) relative overflow-hidden">
    <div class="container mx-auto px-4 relative">
      <div class="max-w-2xl mx-auto lg:mr-20">
        <h1 class="font-heading font-bold text-4xl sm:text-5xl sm:text-8xl lg:text-9xl mb-12 md:mb-16 text-(--b-heading)">{{ $data['title'] }}</h1>
        <div class="max-w-lg mx-auto">
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="text-xl font-medium mb-5">{{ $data['subtitle'] }}</p>
          @endif
          <x-pb::button :pb="$pb" :button="$data['button']" class="group inline-flex items-center text-2xl font-bold"><x-slot:after><span class="animate-bounce"><svg width="11" height="12" viewbox="0 0 11 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M2.95669 1.75742L9.55635 1.75742M9.55635 1.75742L9.55635 8.35709M9.55635 1.75742L1.07107 10.2427" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg></span></x-slot:after></x-pb::button>
        </div>
      </div>
    </div>
  </div>
</div>
