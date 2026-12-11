<div class="relative overflow-hidden overflow-x-clip">
  <div class="relative container mx-auto px-4">
    <div class="lg:max-w-3xl mx-auto text-center">
      <h1 class="font-heading text-5xl sm:text-8xl xl:text-9xl text-(--b-heading) tracking-tighter mb-14">{{ $data['title'] }}</h1>
      <x-pb::button :pb="$pb" :button="$data['button']" class="pb-btn-secondary group inline-flex mb-3 sm:mb-0 sm:mr-4 py-5 px-8 leading-none items-center justify-center"><x-slot:after><span class="group-hover:rotate-45 transform transition duration-75"><svg width="10" height="11" viewbox="0 0 10 11" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M9 1.5L1 9.5" stroke="currentColor" stroke-width="1.3" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path><path d="M9 8.83571V1.5H1.66429" stroke="currentColor" stroke-width="1.3" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path></svg></span></x-slot:after></x-pb::button>
    </div>
  </div>
</div>
