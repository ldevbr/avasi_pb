  @if ($elements['items'] && filled($data['items']))
  <div class="overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-wrap -mx-4 xl:-mx-8">
      @foreach ($data['items'] as $item)
      <div class="w-full sm:w-1/2 lg:w-1/3 p-4 xl:p-8 xl:py-6">
        <div class="pb-card relative p-8 md:p-12 bg-(--b-background)">
          <span class="pb-heading pb-card absolute right-4 top-4 py-1 px-3 text-(--b-accent) uppercase bg-(--b-accent)/10">{{ $item['title'] }}</span>
          <div class="flex flex-wrap items-center mb-8">
            <div class="lg:w-1/3 2xl:w-24 mb-6 lg:mb-0">
              <div class="pb-card flex items-center justify-center bg-(--b-background) shadow-xs">
              </div>
            </div>
            <div class="w-full lg:w-2/3 md:pl-3 xl:pl-9">
              <h2 class="text-(--b-heading)">{{ $item['text'] }}</h2>
              <p class="text-(--b-text)">{{ $item['extra_text'] }}</p>
            </div>
          </div>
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
          <div class="flex flex-wrap items-center justify-between pb-4 mb-6 xl:mb-10">
            <div class="flex">
              <h3 class="text-sm text-(--b-heading)">{{ $item['extra_text_7'] }}</h3>
            </div>
            <p class="text-sm text-(--b-text)">{{ $item['extra_text_8'] }}</p>
          </div>
          <div class="flex flex-wrap items-center">
            <div class="w-full 2xl:w-auto mb-3 2xl:mb-0 2xl:mr-9">@include('page-builder.partials.button', ['button' => $item['button'], 'class' => 'pb-btn w-full'])</div>
            <div class="w-full 2xl:w-auto">
              <x-pb::button :pb="$pb" :button="$item['button_2']" class="pb-btn-secondary max-w-max mx-auto"><x-slot:after><svg width="16" height="13" viewbox="0 0 16 13" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M10.8 1L15 7H1" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path><path d="M11 12L15 7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg></x-slot:after></x-pb::button>
            </div>
          </div>
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
  @endif
