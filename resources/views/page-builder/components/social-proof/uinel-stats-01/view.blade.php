  @if ($elements['items'] && filled($data['items']))
  <div class="overflow-x-clip">
  <div class="pb-container">
    @foreach ($data['items'] as $item)
    <div class="pb-card relative px-8 pt-12 pb-16 mb-10 bg-(--b-background)">
      <span class="pb-heading pb-card absolute right-8 top-8 py-1 px-3 text-(--b-accent) uppercase bg-(--b-accent)/10">{{ $item['title'] }}</span>
      <div class="flex flex-wrap items-start">
        <div class="w-full md:w-auto mb-6 md:mb-0">
          <div class="pb-card flex items-center justify-center w-24 h-24 mr-9 bg-(--b-background) shadow-xs">
          </div>
        </div>
        <div class="w-full md:flex-1">
          <h2 class="text-(--b-heading)">{{ $item['text'] }}</h2>
          <p class="mb-8 text-(--b-text)">{{ $item['extra_text'] }}</p>
          <p class="mb-8 text-(--b-text)">{{ $item['extra_text_2'] }}</p>
          <div class="flex items-start xl:items-center justify-between pb-4 mb-4 border-b border-(--b-text)/20">
            <div class="flex">
              <h3 class="text-sm text-(--b-heading)">{{ $item['extra_text_3'] }}</h3>
            </div>
            <p class="text-sm text-right text-(--b-text)">{{ $item['extra_text_4'] }}</p>
          </div>
          <div class="flex flex-wrap items-center justify-between pb-4 mb-4 border-b border-(--b-text)/20">
            <div class="flex">
              <h3 class="text-sm text-(--b-heading)">{{ $item['extra_text_5'] }}</h3>
            </div>
            <p class="text-sm text-(--b-text)">{{ $item['extra_text_6'] }}</p>
          </div>
          <div class="flex flex-wrap items-center justify-between pb-4 mb-6 xl:mb-12">
            <div class="flex">
              <h3 class="text-sm text-(--b-heading)">{{ $item['extra_text_7'] }}</h3>
            </div>
            <p class="text-sm text-(--b-text)">{{ $item['extra_text_8'] }}</p>
          </div>
        </div>
      </div>
      <div class="flex flex-wrap items-center justify-center">
        <div class="w-full sm:w-auto mb-4 sm:mb-0 sm:mr-9">@include('page-builder.partials.button', ['button' => $item['button'], 'class' => 'pb-btn w-full'])</div>
        <div class="w-full sm:w-auto">
          <x-pb::button :pb="$pb" :button="$item['button_2']" class="pb-btn-secondary max-w-max mx-auto"><x-slot:after><svg width="16" height="13" viewbox="0 0 16 13" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M10.8 1L15 7H1" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path><path d="M11 12L15 7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg></x-slot:after></x-pb::button>
        </div>
      </div>
    </div>
    @endforeach
    </div>
</div>
  @endif
