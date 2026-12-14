<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-wrap -m-8">
      <div class="w-full md:w-1/2 xl:w-1/3 p-8">
        <div class="md:max-w-sm">
          <h2 class="pb-title mb-4 text-(--b-heading)">{{ $data['title'] }}</h2>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="pb-lead text-(--b-heading)">{{ $data['subtitle'] }}</p>
          @endif
        </div>
      </div>
      @if ($elements['items'] && filled($data['items']))
      <div class="w-full md:w-1/2 xl:w-2/3 p-8">
        <div class="flex flex-wrap justify-end -m-4">
          @foreach ($data['items'] as $item)
          <div class="w-full xl:w-auto p-4">
            <div class="xl:max-w-sm h-full">
              <div class="pb-card px-9 py-8 h-full bg-(--b-heading) shadow-2xl text-(--b-background)">
                <div class="flex flex-col justify-between h-full">
                  <div>
                    <svg class="mb-9" width="51" height="51" viewbox="0 0 51 51" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M23.6186 46.4724L36.6794 13.8038L4.01089 26.8647L11.6252 34.5008L30.1436 20.3397L15.9825 38.8581L23.6186 46.4724Z" fill="currentColor"></path>
                    </svg>
                    <h3 class="pb-heading mb-5 text-(--b-background)">{{ $item['title'] }}</h3>
                    <p class="mb-24 text-(--b-background)">{{ $item['text'] }}</p>
                  </div>
                  <x-pb::button :pb="$pb" :button="$item['button']" class="pb-link inline-flex items-center max-w-max"><x-slot:after><svg width="19" height="18" viewbox="0 0 19 18" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M11 3.75L16.25 9M16.25 9L11 14.25M16.25 9L2.75 9" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg></x-slot:after></x-pb::button>
                </div>
              </div>
            </div>
          </div>
          @endforeach
          </div>
      </div>
      @endif
    </div>
  </div>
</div>
