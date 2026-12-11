<div class="px-4 lg:px-18 overflow-x-clip">
  <div class="rounded-2xl px-4 lg:px-10">
    <div class="flex flex-wrap -m-4 mb-8">
      <div class="w-full md:w-2/3 p-4">
        <div class="h-full border-2 border-(--b-text)/50 rounded-3xl py-18 lg:py-32 pl-4 lg:pl-18 pr-4 lg:pr-16">
          <h1 class="font-heading mb-12 font-semibold text-6xl sm:text-9xl xl:text-9xl max-w-7xl text-(--b-heading)">{{ $data['title'] }} <span class="bg-(--b-accent)/10 rounded-lg px-4 inline-block">{{ $data['title_highlight'] }}</span> {{ $data['title_end'] }}</h1>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <h2 class="font-heading text-(--b-heading) tracking-tight text-2xl font-semibold mb-24">{{ $data['subtitle'] }}</h2>
          @endif
          <div class="flex flex-wrap items-center gap-8">
            @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary inline-flex justify-center items-center text-center h-20 p-5 font-semibold tracking-tight text-2xl'])
            @if ($elements['secondary_button'])
            <x-pb::button :pb="$pb" :button="$data['secondary_button']" class="group inline-flex justify-center items-center text-center tracking-tight gap-3"><x-slot:after><div class="w-6 h-6 rounded-full border border-(--b-text)/20 group-hover:border-(--b-text)/20 transition duration-200 flex items-center justify-center"><svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewbox="0 0 12 12" fill="none"><path fill-rule="evenodd" clip-rule="evenodd" d="M6 1L5.2825 1.6965L9.086 5.5H1V6.5H9.086L5.293 10.293L6 11L11 6L6 1Z" fill="currentColor"></path></svg></div></x-slot:after></x-pb::button>
            @endif
          </div>
        </div>
      </div>
      <div class="w-full md:w-1/3 p-4">
        <div class="relative h-56 md:h-full">
          @if ($elements['background'] && ($backgroundUrl = $pb->image($data['background'])))
          <img src="{{ $backgroundUrl }}" alt="" class="absolute inset-0 rounded-3xl w-full h-full object-cover" aria-hidden="true">
          <div class="absolute inset-0 bg-(--b-background)/70" aria-hidden="true"></div>
          @endif
        </div>
      </div>
    </div>
    <div class="flex flex-wrap -m-2">
      <div class="w-full md:w-1/3 p-2">
        <div class="rounded-4xl p-8 bg-(--b-accent)/10 h-full relative overflow-hidden">
          <div class="flex flex-col items-start justify-between gap-6 h-full relative z-20">
            @if ($elements['note'] && filled($data['note']))
            <h2 class="font-heading text-3xl tracking-tight font-semibold max-w-xs text-(--b-heading)">{{ $data['note'] }}</h2>
            @endif
            @if ($elements['link'])
            <x-pb::button :pb="$pb" :button="$data['link']" class="group inline-flex justify-center items-center text-center tracking-tight gap-3"><x-slot:after><div class="w-6 h-6 bg-(--b-background) rounded-full border border-(--b-text)/20 group-hover:border-(--b-text)/20 transition duration-200 flex items-center justify-center"><svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewbox="0 0 12 12" fill="none"><path fill-rule="evenodd" clip-rule="evenodd" d="M6 1L5.2825 1.6965L9.086 5.5H1V6.5H9.086L5.293 10.293L6 11L11 6L6 1Z" fill="currentColor"></path></svg></div></x-slot:after></x-pb::button>
            @endif
          </div>
          @if ($elements['image'])
          @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'absolute h-32 sm:h-52 object-cover bottom-0 right-0 z-10', 'placeholderClass' => 'absolute h-32 sm:h-52 object-cover bottom-0 right-0 z-10 w-full'])
          @endif
        </div>
      </div>
      <div class="w-full md:w-1/3 p-2">
        <div class="rounded-4xl border-2 border-(--b-text)/50 h-full p-8">
          <div class="flex items-center justify-between flex-wrap -m-2">
            <div class="w-full xl:w-1/2 p-2">
              @if ($elements['extra_text'] && filled($data['extra_text']))
              <h2 class="font-heading tracking-tight text-3xl font-semibold mb-4 text-(--b-heading)">{{ $data['extra_text'] }}</h2>
              @endif
              @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
              <p class="text-(--b-text) tracking-tight text-lg font-medium max-w-xs">{{ $data['extra_text_2'] }}</p>
              @endif
            </div>
            <div class="w-full xl:w-1/2 p-2">
            </div>
          </div>
        </div>
      </div>
      <div class="w-full md:w-1/3 p-2">
        <div class="p-8 h-full">
          @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
          <h2 class="font-heading text-5xl tracking-tight font-semibold mb-7 max-w-xs text-(--b-heading)">{{ $data['extra_text_3'] }}</h2>
          @endif
          @if ($elements['link_2'])
          <x-pb::button :pb="$pb" :button="$data['link_2']" class="group inline-flex justify-center items-center text-center tracking-tight gap-3"><x-slot:after><div class="w-6 h-6 bg-(--b-background) rounded-full border border-(--b-text)/20 group-hover:border-(--b-text)/20 transition duration-200 flex items-center justify-center"><svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewbox="0 0 12 12" fill="none"><path fill-rule="evenodd" clip-rule="evenodd" d="M6 1L5.2825 1.6965L9.086 5.5H1V6.5H9.086L5.293 10.293L6 11L11 6L6 1Z" fill="currentColor"></path></svg></div></x-slot:after></x-pb::button>
          @endif
        </div>
      </div>
    </div>
  </div>
</div>
