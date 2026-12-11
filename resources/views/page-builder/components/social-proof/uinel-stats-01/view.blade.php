<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="relative px-8 pt-12 pb-16 mb-10 bg-(--b-background) rounded-2xl">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="absolute right-8 top-8 py-1 px-3 text-(--b-accent) leading-5 font-bold uppercase bg-(--b-accent)/10 rounded-2xl">{{ $data['badge'] }}</span>
      @endif
      <div class="flex flex-wrap items-start">
        <div class="w-full md:w-auto mb-6 md:mb-0">
          <div class="flex items-center justify-center w-24 h-24 mr-9 bg-(--b-background) rounded-4xl shadow-xs">
          </div>
        </div>
        <div class="w-full md:flex-1">
          <h2 class="text-xl font-heading font-medium leading-10 text-(--b-heading)">{{ $data['title'] }}</h2>
          @if ($elements['items'] && filled($data['items']))
          @foreach ($data['items'] as $item)
          <p class="mb-8 text-(--b-text) font-heading">{{ $item['text'] }}</p>
          @endforeach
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
          </div>
      </div>
      <div class="flex flex-wrap items-center justify-center">
        <div class="w-full sm:w-auto mb-4 sm:mb-0 sm:mr-9">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn block py-4 px-7 w-full text-lg leading-3 font-medium tracking-tighter font-heading text-center'])</div>
        @if ($elements['secondary_button'])
        <div class="w-full sm:w-auto">
          <x-pb::button :pb="$pb" :button="$data['secondary_button']" class="pb-btn-secondary flex items-center pb-1 text-xl font-bold tracking-tight max-w-max mx-auto border-b"><x-slot:after><svg width="16" height="13" viewbox="0 0 16 13" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M10.8 1L15 7H1" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path><path d="M11 12L15 7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg></x-slot:after></x-pb::button>
        </div>
        @endif
      </div>
    </div>
    <div class="relative px-8 pt-12 pb-16 mb-10 bg-(--b-background) rounded-2xl">
      @if ($elements['note'] && filled($data['note']))
      <span class="absolute right-8 top-8 py-1 px-3 text-(--b-accent) leading-5 font-bold uppercase bg-(--b-accent)/10 rounded-2xl">{{ $data['note'] }}</span>
      @endif
      <div class="flex flex-wrap items-start">
        <div class="w-full md:w-auto mb-6 md:mb-0">
          <div class="flex items-center justify-center w-24 h-24 mr-9 bg-(--b-background) rounded-4xl shadow-xs">
          </div>
        </div>
        <div class="w-full md:flex-1">
          @if ($elements['extra_text'] && filled($data['extra_text']))
          <h2 class="text-xl font-heading font-medium leading-10 text-(--b-heading)">{{ $data['extra_text'] }}</h2>
          @endif
          @if ($elements['items_3'] && filled($data['items_3']))
          @foreach ($data['items_3'] as $item)
          <p class="mb-8 text-(--b-text) font-heading">{{ $item['text'] }}</p>
          @endforeach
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
          </div>
      </div>
      <div class="flex flex-wrap items-center justify-center">
        @if ($elements['link'])
        <div class="w-full sm:w-auto mb-4 sm:mb-0 sm:mr-9">@include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'pb-btn block py-4 px-7 w-full text-lg leading-3 font-medium tracking-tighter font-heading text-center'])</div>
        @endif
        @if ($elements['link_2'])
        <div class="w-full sm:w-auto">
          <x-pb::button :pb="$pb" :button="$data['link_2']" class="pb-btn-secondary flex items-center pb-1 text-xl font-bold tracking-tight max-w-max mx-auto border-b"><x-slot:after><svg width="16" height="13" viewbox="0 0 16 13" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M10.8 1L15 7H1" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path><path d="M11 12L15 7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg></x-slot:after></x-pb::button>
        </div>
        @endif
      </div>
    </div>
    <div class="relative px-8 pt-12 pb-16 bg-(--b-background) rounded-2xl">
      @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
      <span class="absolute right-8 top-8 py-1 px-3 text-(--b-accent) leading-5 font-bold uppercase bg-(--b-accent)/10 rounded-2xl">{{ $data['extra_text_2'] }}</span>
      @endif
      <div class="flex flex-wrap items-start">
        <div class="w-full md:w-auto mb-6 md:mb-0">
          <div class="flex items-center justify-center w-24 h-24 mr-9 bg-(--b-background) rounded-4xl shadow-xs">
          </div>
        </div>
        <div class="w-full md:flex-1">
          @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
          <h2 class="text-xl font-heading font-medium leading-10 text-(--b-heading)">{{ $data['extra_text_3'] }}</h2>
          @endif
          @if ($elements['items_5'] && filled($data['items_5']))
          @foreach ($data['items_5'] as $item)
          <p class="mb-8 text-(--b-text) font-heading">{{ $item['text'] }}</p>
          @endforeach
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
          </div>
      </div>
      <div class="flex flex-wrap items-center justify-center">
        @if ($elements['link_3'])
        <div class="w-full sm:w-auto mb-4 sm:mb-0 sm:mr-9">@include('page-builder.partials.button', ['button' => $data['link_3'], 'class' => 'pb-btn block py-4 px-7 w-full text-lg leading-3 font-medium tracking-tighter font-heading text-center'])</div>
        @endif
        @if ($elements['link_4'])
        <div class="w-full sm:w-auto">
          <x-pb::button :pb="$pb" :button="$data['link_4']" class="pb-btn-secondary flex items-center pb-1 text-xl font-bold tracking-tight max-w-max mx-auto border-b"><x-slot:after><svg width="16" height="13" viewbox="0 0 16 13" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M10.8 1L15 7H1" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path><path d="M11 12L15 7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg></x-slot:after></x-pb::button>
        </div>
        @endif
      </div>
    </div>
  </div>
</div>
