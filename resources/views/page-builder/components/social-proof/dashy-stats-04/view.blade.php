<div class="overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap -m-3">
      <div class="w-full sm:w-1/2 md:w-1/3 p-3">
        <div class="px-5 py-3.5 h-full bg-(--b-background) border rounded-lg">
          <div class="flex flex-wrap items-center justify-between -m-1">
            @if ($elements['badge'] && filled($data['badge']))
            <div class="w-auto p-1">
              <p class="text-sm text-(--b-text) font-medium">{{ $data['badge'] }}</p>
            </div>
            @endif
            @if ($elements['link'])
            <div class="w-auto p-1">
              <x-pb::button :pb="$pb" :button="$data['link']" class="inline-flex text-xs hover:text-(--b-text) font-medium"><x-slot:after><svg width="16" height="16" viewbox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12.6668 6L8.00016 10.6667L3.3335 6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path></svg></x-slot:after></x-pb::button>
            </div>
            @endif
          </div>
          <div class="flex flex-wrap justify-between -m-1">
            <div class="w-full sm:w-5/12 p-1">
              <h3 class="font-heading mb-1 text-3xl tracking-tight font-semibold text-(--b-heading)">{{ $data['title'] }}</h3>
            </div>
            <div class="w-full sm:w-7/12 p-1">
              <div class="chart"></div>
            </div>
          </div>
        </div>
      </div>
      <div class="w-full sm:w-1/2 md:w-1/3 p-3">
        <div class="px-5 py-3.5 h-full bg-(--b-background) border rounded-lg">
          <div class="flex flex-wrap items-center justify-between -m-1">
            @if ($elements['note'] && filled($data['note']))
            <div class="w-auto p-1">
              <p class="text-sm text-(--b-text) font-medium">{{ $data['note'] }}</p>
            </div>
            @endif
            <div class="w-auto p-1">
              <x-pb::button :pb="$pb" :button="$data['button']" class="inline-flex text-xs hover:text-(--b-text) font-medium"><x-slot:after><svg width="16" height="16" viewbox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12.6668 6L8.00016 10.6667L3.3335 6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path></svg></x-slot:after></x-pb::button>
            </div>
          </div>
          <div class="flex flex-wrap justify-between -m-1">
            @if ($elements['extra_text'] && filled($data['extra_text']))
            <div class="w-full sm:w-5/12 p-1">
              <h3 class="font-heading mb-1 text-3xl tracking-tight font-semibold text-(--b-heading)">{{ $data['extra_text'] }}</h3>
            </div>
            @endif
            <div class="w-full sm:w-7/12 p-1">
              <div class="chart"></div>
            </div>
          </div>
        </div>
      </div>
      <div class="w-full sm:w-1/2 md:w-1/3 p-3">
        <div class="px-5 py-3.5 h-full bg-(--b-background) border rounded-lg">
          <div class="flex flex-wrap items-center justify-between -m-1">
            @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
            <div class="w-auto p-1">
              <p class="text-sm text-(--b-text) font-medium">{{ $data['extra_text_2'] }}</p>
            </div>
            @endif
            @if ($elements['secondary_button'])
            <div class="w-auto p-1">
              <x-pb::button :pb="$pb" :button="$data['secondary_button']" class="inline-flex text-xs hover:text-(--b-text) font-medium"><x-slot:after><svg width="16" height="16" viewbox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12.6668 6L8.00016 10.6667L3.3335 6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path></svg></x-slot:after></x-pb::button>
            </div>
            @endif
          </div>
          <div class="flex flex-wrap justify-between -m-1">
            @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
            <div class="w-full sm:w-5/12 p-1">
              <h3 class="font-heading mb-1 text-3xl tracking-tight font-semibold text-(--b-heading)">{{ $data['extra_text_3'] }}</h3>
            </div>
            @endif
            <div class="w-full sm:w-7/12 p-1">
              <div class="chart"></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
