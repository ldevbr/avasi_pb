<div class="overflow-hidden overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="relative max-w-2xl mx-auto">
      <div class="flex flex-wrap -mx-4">
        <div class="w-full md:w-1/2 px-4 mb-8 md:mb-0">
          <h2 class="text-2xl text-(--b-heading) uppercase font-heading">{{ $data['title'] }}</h2>
        </div>
        <div class="w-full md:w-1/2 px-4">
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="mb-16 text-xl text-(--b-text)">{{ $data['subtitle'] }}</p>
          @endif
          <x-pb::button :pb="$pb" :button="$data['button']" class="pb-btn inline-flex items-center py-4 px-6 transform"><x-slot:before><svg class="mr-3" width="16" height="9" viewbox="0 0 16 9" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12.01 3.16553H0V5.24886H12.01V8.37386L16 4.20719L12.01 0.0405273V3.16553Z" fill="black"></path></svg></x-slot:before></x-pb::button>
        </div>
      </div>
    </div>
  </div>
</div>
