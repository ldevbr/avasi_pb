<div class="relative overflow-hidden overflow-x-clip">
  <div>
    <div class="container px-4 mx-auto">
      <div class="flex flex-wrap -mx-4">
        <div class="w-full md:w-1/2 3xl:w-1/4 px-4 mb-20 3xl:mb-0">
          <div class="max-w-xs mx-auto px-10">
            @if ($elements['badge'] && filled($data['badge']))
            <div class="flex w-26 h-26 mb-12 items-center justify-center rounded-full bg-(--b-background)">
              <span class="font-heading text-3xl">{{ $data['badge'] }}</span>
            </div>
            @endif
            <h4 class="font-heading text-2xl mb-6 text-(--b-heading)">{{ $data['title'] }}</h4>
            @if ($elements['subtitle'] && filled($data['subtitle']))
            <p class="font-light mb-14">{{ $data['subtitle'] }}</p>
            @endif
            <x-pb::button :pb="$pb" :button="$data['button']" class="inline-flex items-center text-(--b-accent) hover:text-(--b-accent)"><x-slot:before><svg width="14" height="11" viewbox="0 0 14 11" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7.89471 0L6.81484 0.972812L11.0771 4.8125L0 4.8125L0 6.1875L11.0771 6.1875L6.81484 10.0272L7.89471 11L14 5.5L7.89471 0Z" fill="currentColor"></path></svg></x-slot:before></x-pb::button>
          </div>
        </div>
        <div class="w-full md:w-1/2 3xl:w-1/4 px-4 mb-20 3xl:mb-0">
          <div class="max-w-xs mx-auto px-10">
            @if ($elements['note'] && filled($data['note']))
            <div class="flex w-26 h-26 mb-12 items-center justify-center rounded-full bg-(--b-background)">
              <span class="font-heading text-3xl">{{ $data['note'] }}</span>
            </div>
            @endif
            @if ($elements['extra_text'] && filled($data['extra_text']))
            <h4 class="font-heading text-2xl mb-6 text-(--b-heading)">{{ $data['extra_text'] }}</h4>
            @endif
            @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
            <p class="font-light mb-14">{{ $data['extra_text_2'] }}</p>
            @endif
            @if ($elements['secondary_button'])
            <x-pb::button :pb="$pb" :button="$data['secondary_button']" class="inline-flex items-center text-(--b-accent) hover:text-(--b-accent)"><x-slot:before><svg width="14" height="11" viewbox="0 0 14 11" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7.89471 0L6.81484 0.972812L11.0771 4.8125L0 4.8125L0 6.1875L11.0771 6.1875L6.81484 10.0272L7.89471 11L14 5.5L7.89471 0Z" fill="currentColor"></path></svg></x-slot:before></x-pb::button>
            @endif
          </div>
        </div>
        <div class="w-full md:w-1/2 3xl:w-1/4 px-4 mb-20 lg:mb-0">
          <div class="max-w-xs mx-auto px-10">
            @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
            <div class="flex w-26 h-26 mb-12 items-center justify-center rounded-full bg-(--b-background)">
              <span class="font-heading text-3xl">{{ $data['extra_text_3'] }}</span>
            </div>
            @endif
            @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
            <h4 class="font-heading text-2xl mb-6 text-(--b-heading)">{{ $data['extra_text_4'] }}</h4>
            @endif
            @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
            <p class="font-light mb-14">{{ $data['extra_text_5'] }}</p>
            @endif
            @if ($elements['link'])
            <x-pb::button :pb="$pb" :button="$data['link']" class="inline-flex items-center text-(--b-accent) hover:text-(--b-accent)"><x-slot:before><svg width="14" height="11" viewbox="0 0 14 11" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7.89471 0L6.81484 0.972812L11.0771 4.8125L0 4.8125L0 6.1875L11.0771 6.1875L6.81484 10.0272L7.89471 11L14 5.5L7.89471 0Z" fill="currentColor"></path></svg></x-slot:before></x-pb::button>
            @endif
          </div>
        </div>
        <div class="w-full md:w-1/2 3xl:w-1/4 px-4">
          <div class="max-w-xs mx-auto px-10">
            @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
            <div class="flex w-26 h-26 mb-12 items-center justify-center rounded-full bg-(--b-background)">
              <span class="font-heading text-3xl">{{ $data['extra_text_6'] }}</span>
            </div>
            @endif
            @if ($elements['extra_text_7'] && filled($data['extra_text_7']))
            <h4 class="font-heading text-2xl mb-6 text-(--b-heading)">{{ $data['extra_text_7'] }}</h4>
            @endif
            @if ($elements['extra_text_8'] && filled($data['extra_text_8']))
            <p class="font-light mb-14">{{ $data['extra_text_8'] }}</p>
            @endif
            @if ($elements['link_2'])
            <x-pb::button :pb="$pb" :button="$data['link_2']" class="inline-flex items-center text-(--b-accent) hover:text-(--b-accent)"><x-slot:before><svg width="14" height="11" viewbox="0 0 14 11" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7.89471 0L6.81484 0.972812L11.0771 4.8125L0 4.8125L0 6.1875L11.0771 6.1875L6.81484 10.0272L7.89471 11L14 5.5L7.89471 0Z" fill="currentColor"></path></svg></x-slot:before></x-pb::button>
            @endif
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
