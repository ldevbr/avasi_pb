<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap -mx-4 xl:-mx-8">
      <div class="w-full sm:w-1/2 lg:w-1/3 p-4 xl:p-8 xl:py-6">
        <div class="relative p-8 md:p-12 bg-(--b-background) rounded-2xl">
          @if ($elements['badge'] && filled($data['badge']))
          <span class="absolute right-4 top-4 py-1 px-3 text-(--b-accent) leading-5 font-bold uppercase bg-(--b-accent)/10 rounded-2xl">{{ $data['badge'] }}</span>
          @endif
          <div class="flex flex-wrap items-center mb-8">
            <div class="lg:w-1/3 2xl:w-24 mb-6 lg:mb-0">
              <div class="flex items-center justify-center bg-(--b-background) rounded-4xl shadow-xs">
              </div>
            </div>
            <div class="w-full lg:w-2/3 md:pl-3 xl:pl-9">
              <h2 class="text-xl font-heading font-medium 2xl:leading-10 text-(--b-heading)">{{ $data['title'] }}</h2>
              @if ($elements['subtitle'] && filled($data['subtitle']))
              <p class="text-(--b-text) font-heading">{{ $data['subtitle'] }}</p>
              @endif
            </div>
          </div>
          @if ($elements['extra_text'] && filled($data['extra_text']))
          <p class="mb-8 text-(--b-text) font-heading">{{ $data['extra_text'] }}</p>
          @endif
          @if ($elements['items'] && filled($data['items']))
          @foreach ($data['items'] as $item)
          <div class="flex items-start xl:items-center justify-between pb-4 mb-4 border-b border-(--b-text)/20">
            <div class="flex">
              <h3 class="text-sm font-medium tracking-tighter text-(--b-heading)">{{ $item['title'] }}</h3>
            </div>
            <p class="text-right text-sm text-(--b-text) font-heading">{{ $item['text'] }}</p>
          </div>
          @endforeach
          @endif
          <div class="flex flex-wrap items-center">
            <div class="w-full 2xl:w-auto mb-3 2xl:mb-0 2xl:mr-9">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn block py-4 px-7 w-full text-lg leading-3 font-medium tracking-tighter font-heading text-center'])</div>
            @if ($elements['secondary_button'])
            <div class="w-full 2xl:w-auto">
              <x-pb::button :pb="$pb" :button="$data['secondary_button']" class="pb-btn-secondary flex items-center pb-1 text-xl font-bold tracking-tight max-w-max mx-auto border-b"><x-slot:after><svg width="16" height="13" viewbox="0 0 16 13" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M10.8 1L15 7H1" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path><path d="M11 12L15 7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg></x-slot:after></x-pb::button>
            </div>
            @endif
          </div>
        </div>
      </div>
      <div class="w-full sm:w-1/2 lg:w-1/3 p-4 xl:p-8 xl:py-6">
        <div class="relative p-8 md:p-12 bg-(--b-background) rounded-2xl">
          @if ($elements['note'] && filled($data['note']))
          <span class="absolute right-4 top-4 py-1 px-3 text-(--b-accent) leading-5 font-bold uppercase bg-(--b-accent)/10 rounded-2xl">{{ $data['note'] }}</span>
          @endif
          <div class="flex flex-wrap items-center mb-8">
            <div class="w-24 lg:w-1/3 2xl:w-24 mb-6 lg:mb-0">
              <div class="flex items-center justify-center bg-(--b-background) rounded-4xl shadow-xs">
              </div>
            </div>
            <div class="w-full md:w-2/3 md:pl-3 xl:pl-9">
              @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
              <h2 class="text-xl font-heading font-medium 2xl:leading-10 text-(--b-heading)">{{ $data['extra_text_2'] }}</h2>
              @endif
              @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
              <p class="text-(--b-text) font-heading">{{ $data['extra_text_3'] }}</p>
              @endif
            </div>
          </div>
          @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
          <p class="mb-8 text-(--b-text) font-heading">{{ $data['extra_text_4'] }}</p>
          @endif
          @if ($elements['items_2'] && filled($data['items_2']))
          @foreach ($data['items_2'] as $item)
          <div class="flex items-start xl:items-center justify-between pb-4 mb-4 border-b border-(--b-text)/20">
            <div class="flex">
              <h3 class="text-sm font-medium tracking-tighter text-(--b-heading)">{{ $item['title'] }}</h3>
            </div>
            <p class="text-right text-sm text-(--b-text) font-heading">{{ $item['text'] }}</p>
          </div>
          @endforeach
          @endif
          <div class="flex flex-wrap items-center">
            @if ($elements['link'])
            <div class="w-full 2xl:w-auto mb-3 2xl:mb-0 2xl:mr-9">@include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'pb-btn block py-4 px-7 w-full text-lg leading-3 font-medium tracking-tighter font-heading text-center'])</div>
            @endif
            @if ($elements['link_2'])
            <div class="w-full 2xl:w-auto">
              <x-pb::button :pb="$pb" :button="$data['link_2']" class="pb-btn-secondary flex items-center pb-1 text-xl font-bold tracking-tight max-w-max mx-auto border-b"><x-slot:after><svg width="16" height="13" viewbox="0 0 16 13" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M10.8 1L15 7H1" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path><path d="M11 12L15 7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg></x-slot:after></x-pb::button>
            </div>
            @endif
          </div>
        </div>
      </div>
      <div class="w-full sm:w-1/2 lg:w-1/3 p-4 xl:p-8 xl:py-6">
        <div class="relative p-8 md:p-12 bg-(--b-background) rounded-2xl">
          @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
          <span class="absolute right-4 top-4 py-1 px-3 text-(--b-accent) leading-5 font-bold uppercase bg-(--b-accent)/10 rounded-2xl">{{ $data['extra_text_5'] }}</span>
          @endif
          <div class="flex flex-wrap items-center mb-8">
            <div class="w-24 lg:w-1/3 2xl:w-24 mb-6 lg:mb-0">
              <div class="flex items-center justify-center bg-(--b-background) rounded-4xl shadow-xs">
              </div>
            </div>
            <div class="w-full md:w-2/3 md:pl-3 xl:pl-9">
              @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
              <h2 class="text-xl font-heading font-medium 2xl:leading-10 text-(--b-heading)">{{ $data['extra_text_6'] }}</h2>
              @endif
              @if ($elements['extra_text_7'] && filled($data['extra_text_7']))
              <p class="text-(--b-text) font-heading">{{ $data['extra_text_7'] }}</p>
              @endif
            </div>
          </div>
          @if ($elements['extra_text_8'] && filled($data['extra_text_8']))
          <p class="mb-8 text-(--b-text) font-heading">{{ $data['extra_text_8'] }}</p>
          @endif
          @if ($elements['items_3'] && filled($data['items_3']))
          @foreach ($data['items_3'] as $item)
          <div class="flex items-start xl:items-center justify-between pb-4 mb-4 border-b border-(--b-text)/20">
            <div class="flex">
              <h3 class="text-sm font-medium tracking-tighter text-(--b-heading)">{{ $item['title'] }}</h3>
            </div>
            <p class="text-right text-sm text-(--b-text) font-heading">{{ $item['text'] }}</p>
          </div>
          @endforeach
          @endif
          <div class="flex flex-wrap items-center">
            @if ($elements['link_3'])
            <div class="w-full 2xl:w-auto mb-3 2xl:mb-0 2xl:mr-9">@include('page-builder.partials.button', ['button' => $data['link_3'], 'class' => 'pb-btn block py-4 px-7 w-full text-lg leading-3 font-medium tracking-tighter font-heading text-center'])</div>
            @endif
            @if ($elements['link_4'])
            <div class="w-full 2xl:w-auto">
              <x-pb::button :pb="$pb" :button="$data['link_4']" class="pb-btn-secondary flex items-center pb-1 text-xl font-bold tracking-tight max-w-max mx-auto border-b"><x-slot:after><svg width="16" height="13" viewbox="0 0 16 13" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M10.8 1L15 7H1" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path><path d="M11 12L15 7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg></x-slot:after></x-pb::button>
            </div>
            @endif
          </div>
        </div>
      </div>
      <div class="w-full sm:w-1/2 lg:w-1/3 p-4 xl:p-8 xl:py-6">
        <div class="relative p-8 md:p-12 bg-(--b-background) rounded-2xl">
          @if ($elements['extra_text_9'] && filled($data['extra_text_9']))
          <span class="absolute right-4 top-4 py-1 px-3 text-(--b-accent) leading-5 font-bold uppercase bg-(--b-accent)/10 rounded-2xl">{{ $data['extra_text_9'] }}</span>
          @endif
          <div class="flex flex-wrap items-center mb-8">
            <div class="w-24 lg:w-1/3 2xl:w-24 mb-6 lg:mb-0">
              <div class="flex items-center justify-center bg-(--b-background) rounded-4xl shadow-xs">
              </div>
            </div>
            <div class="w-full md:w-2/3 md:pl-3 xl:pl-9">
              @if ($elements['extra_text_10'] && filled($data['extra_text_10']))
              <h2 class="text-xl font-heading font-medium 2xl:leading-10 text-(--b-heading)">{{ $data['extra_text_10'] }}</h2>
              @endif
              @if ($elements['extra_text_11'] && filled($data['extra_text_11']))
              <p class="text-(--b-text) font-heading">{{ $data['extra_text_11'] }}</p>
              @endif
            </div>
          </div>
          @if ($elements['extra_text_12'] && filled($data['extra_text_12']))
          <p class="mb-8 text-(--b-text) font-heading">{{ $data['extra_text_12'] }}</p>
          @endif
          @if ($elements['items_4'] && filled($data['items_4']))
          @foreach ($data['items_4'] as $item)
          <div class="flex items-start xl:items-center justify-between pb-4 mb-4 border-b border-(--b-text)/20">
            <div class="flex">
              <h3 class="text-sm font-medium tracking-tighter text-(--b-heading)">{{ $item['title'] }}</h3>
            </div>
            <p class="text-right text-sm text-(--b-text) font-heading">{{ $item['text'] }}</p>
          </div>
          @endforeach
          @endif
          <div class="flex flex-wrap items-center">
            @if ($elements['link_5'])
            <div class="w-full 2xl:w-auto mb-3 2xl:mb-0 2xl:mr-9">@include('page-builder.partials.button', ['button' => $data['link_5'], 'class' => 'pb-btn block py-4 px-7 w-full text-lg leading-3 font-medium tracking-tighter font-heading text-center'])</div>
            @endif
            @if ($elements['link_6'])
            <div class="w-full 2xl:w-auto">
              <x-pb::button :pb="$pb" :button="$data['link_6']" class="pb-btn-secondary flex items-center pb-1 text-xl font-bold tracking-tight max-w-max mx-auto border-b"><x-slot:after><svg width="16" height="13" viewbox="0 0 16 13" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M10.8 1L15 7H1" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path><path d="M11 12L15 7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg></x-slot:after></x-pb::button>
            </div>
            @endif
          </div>
        </div>
      </div>
      <div class="w-full sm:w-1/2 lg:w-1/3 p-4 xl:p-8 xl:py-6">
        <div class="relative p-8 md:p-12 bg-(--b-background) rounded-2xl">
          @if ($elements['extra_text_13'] && filled($data['extra_text_13']))
          <span class="absolute right-4 top-4 py-1 px-3 text-(--b-accent) leading-5 font-bold uppercase bg-(--b-accent)/10 rounded-2xl">{{ $data['extra_text_13'] }}</span>
          @endif
          <div class="flex flex-wrap items-center mb-8">
            <div class="w-24 lg:w-1/3 2xl:w-24 mb-6 lg:mb-0">
              <div class="flex items-center justify-center bg-(--b-background) rounded-4xl shadow-xs">
              </div>
            </div>
            <div class="w-full md:w-2/3 md:pl-3 xl:pl-9">
              @if ($elements['extra_text_14'] && filled($data['extra_text_14']))
              <h2 class="text-xl font-heading font-medium 2xl:leading-10 text-(--b-heading)">{{ $data['extra_text_14'] }}</h2>
              @endif
              @if ($elements['extra_text_15'] && filled($data['extra_text_15']))
              <p class="text-(--b-text) font-heading">{{ $data['extra_text_15'] }}</p>
              @endif
            </div>
          </div>
          @if ($elements['extra_text_16'] && filled($data['extra_text_16']))
          <p class="mb-8 text-(--b-text) font-heading">{{ $data['extra_text_16'] }}</p>
          @endif
          @if ($elements['items_5'] && filled($data['items_5']))
          @foreach ($data['items_5'] as $item)
          <div class="flex items-start xl:items-center justify-between pb-4 mb-4 border-b border-(--b-text)/20">
            <div class="flex">
              <h3 class="text-sm font-medium tracking-tighter text-(--b-heading)">{{ $item['title'] }}</h3>
            </div>
            <p class="text-right text-sm text-(--b-text) font-heading">{{ $item['text'] }}</p>
          </div>
          @endforeach
          @endif
          <div class="flex flex-wrap items-center">
            @if ($elements['link_7'])
            <div class="w-full 2xl:w-auto mb-3 2xl:mb-0 2xl:mr-9">@include('page-builder.partials.button', ['button' => $data['link_7'], 'class' => 'pb-btn block py-4 px-7 w-full text-lg leading-3 font-medium tracking-tighter font-heading text-center'])</div>
            @endif
            @if ($elements['link_8'])
            <div class="w-full 2xl:w-auto">
              <x-pb::button :pb="$pb" :button="$data['link_8']" class="pb-btn-secondary flex items-center pb-1 text-xl font-bold tracking-tight max-w-max mx-auto border-b"><x-slot:after><svg width="16" height="13" viewbox="0 0 16 13" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M10.8 1L15 7H1" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path><path d="M11 12L15 7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg></x-slot:after></x-pb::button>
            </div>
            @endif
          </div>
        </div>
      </div>
      <div class="w-full sm:w-1/2 lg:w-1/3 p-4 xl:p-8 xl:py-6">
        <div class="relative p-8 md:p-12 bg-(--b-background) rounded-2xl">
          @if ($elements['extra_text_17'] && filled($data['extra_text_17']))
          <span class="absolute right-4 top-4 py-1 px-3 text-(--b-accent) leading-5 font-bold uppercase bg-(--b-accent)/10 rounded-2xl">{{ $data['extra_text_17'] }}</span>
          @endif
          <div class="flex flex-wrap items-center mb-8">
            <div class="w-24 lg:w-1/3 2xl:w-24 mb-6 lg:mb-0">
              <div class="flex items-center justify-center bg-(--b-background) rounded-4xl shadow-xs">
              </div>
            </div>
            <div class="w-full md:w-2/3 md:pl-3 xl:pl-9">
              @if ($elements['extra_text_18'] && filled($data['extra_text_18']))
              <h2 class="text-xl font-heading font-medium 2xl:leading-10 text-(--b-heading)">{{ $data['extra_text_18'] }}</h2>
              @endif
              @if ($elements['extra_text_19'] && filled($data['extra_text_19']))
              <p class="text-(--b-text) font-heading">{{ $data['extra_text_19'] }}</p>
              @endif
            </div>
          </div>
          @if ($elements['extra_text_20'] && filled($data['extra_text_20']))
          <p class="mb-8 text-(--b-text) font-heading">{{ $data['extra_text_20'] }}</p>
          @endif
          @if ($elements['items_6'] && filled($data['items_6']))
          @foreach ($data['items_6'] as $item)
          <div class="flex items-start xl:items-center justify-between pb-4 mb-4 border-b border-(--b-text)/20">
            <div class="flex">
              <h3 class="text-sm font-medium tracking-tighter text-(--b-heading)">{{ $item['title'] }}</h3>
            </div>
            <p class="text-right text-sm text-(--b-text) font-heading">{{ $item['text'] }}</p>
          </div>
          @endforeach
          @endif
          <div class="flex flex-wrap items-center">
            @if ($elements['link_9'])
            <div class="w-full 2xl:w-auto mb-3 2xl:mb-0 2xl:mr-9">@include('page-builder.partials.button', ['button' => $data['link_9'], 'class' => 'pb-btn block py-4 px-7 w-full text-lg leading-3 font-medium tracking-tighter font-heading text-center'])</div>
            @endif
            @if ($elements['link_10'])
            <div class="w-full 2xl:w-auto">
              <x-pb::button :pb="$pb" :button="$data['link_10']" class="pb-btn-secondary flex items-center pb-1 text-xl font-bold tracking-tight max-w-max mx-auto border-b"><x-slot:after><svg width="16" height="13" viewbox="0 0 16 13" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M10.8 1L15 7H1" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path><path d="M11 12L15 7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg></x-slot:after></x-pb::button>
            </div>
            @endif
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
