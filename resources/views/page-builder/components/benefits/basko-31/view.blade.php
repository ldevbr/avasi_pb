<div class="overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="mb-20 max-w-2xl mx-auto text-center">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="inline-block mb-5 px-3 py-1.5 text-sm text-(--b-background) uppercase tracking-tight font-semibold bg-(--b-heading) rounded-full relative">
@if ($elements['background'] && ($backgroundUrl = $pb->image($data['background'])))
<img src="{{ $backgroundUrl }}" alt="" class="absolute inset-0 size-full object-cover" aria-hidden="true">
<div class="absolute inset-0 bg-(--b-background)/70" aria-hidden="true"></div>
@endif{{ $data['badge'] }}</span>
      @endif
      <h2 class="font-heading text-6xl tracking-tighter text-(--b-heading)">{{ $data['title'] }}</h2>
    </div>
    <div class="max-w-7xl mx-auto">
      <div class="flex flex-wrap -m-4">
        <div class="w-full md:w-1/2 p-4">
          <div class="flex flex-wrap -m-4">
            <div class="w-full p-4">
              <div class="relative p-8 bg-(--b-accent)/10 rounded-lg">
                @if ($elements['subtitle'] && filled($data['subtitle']))
                <h3 class="mb-4 text-2xl font-semibold text-(--b-heading)">{{ $data['subtitle'] }}</h3>
                @endif
                @if ($elements['extra_text'] && filled($data['extra_text']))
                <p class="mb-9 md:max-w-sm tracking-tight">{{ $data['extra_text'] }}</p>
                @endif
                @if ($elements['image'])
                @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'relative -right-4 ml-auto mb-10 w-full', 'placeholderClass' => 'relative -right-4 ml-auto mb-10 w-full aspect-[4/3]'])
                @endif
                <x-pb::button :pb="$pb" :button="$data['button']" class="relative z-10 flex items-center font-semibold hover:text-(--b-accent) tracking-tight transition duration-200"><x-slot:after><div class="inline-block"><svg width="23" height="24" viewbox="0 0 23 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M8.95693 7.75693L15.5566 7.75693M15.5566 7.75693L15.5566 14.3566M15.5566 7.75693L7.07132 16.2422" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path></svg></div></x-slot:after></x-pb::button>
              </div>
            </div>
            <div class="w-full p-4">
              <div class="relative p-8 bg-(--b-surface)/10 overflow-hidden rounded-lg">
                @if ($elements['note'] && filled($data['note']))
                <h3 class="mb-4 text-2xl font-semibold text-(--b-heading)">{{ $data['note'] }}</h3>
                @endif
                @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
                <p class="mb-36 md:max-w-sm tracking-tight">{{ $data['extra_text_2'] }}</p>
                @endif
                @if ($elements['secondary_button'])
                <x-pb::button :pb="$pb" :button="$data['secondary_button']" class="relative z-10 flex items-center font-semibold hover:text-(--b-accent) tracking-tight transition duration-200"><x-slot:after><div class="inline-block"><svg width="23" height="24" viewbox="0 0 23 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M8.95693 7.75693L15.5566 7.75693M15.5566 7.75693L15.5566 14.3566M15.5566 7.75693L7.07132 16.2422" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path></svg></div></x-slot:after></x-pb::button>
                @endif
              </div>
            </div>
          </div>
        </div>
        <div class="w-full md:w-1/2 p-4">
          <div class="relative p-8 h-full bg-(--b-accent)/10 overflow-hidden rounded-lg">
            @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
            <h3 class="mb-4 text-2xl font-semibold text-(--b-heading)">{{ $data['extra_text_3'] }}</h3>
            @endif
            @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
            <p class="mb-10 md:max-w-sm tracking-tight">{{ $data['extra_text_4'] }}</p>
            @endif
            @if ($elements['link'])
            <x-pb::button :pb="$pb" :button="$data['link']" class="relative z-10 flex items-center mb-4 font-semibold hover:text-(--b-accent) tracking-tight transition duration-200"><x-slot:after><div class="inline-block"><svg width="23" height="24" viewbox="0 0 23 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M8.95693 7.75693L15.5566 7.75693M15.5566 7.75693L15.5566 14.3566M15.5566 7.75693L7.07132 16.2422" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path></svg></div></x-slot:after></x-pb::button>
            @endif
            <div class="mx-auto">
              @if ($elements['image_2'])
              @include('page-builder.partials.image', ['image' => $data['image_2'], 'class' => 'mx-auto mb-3.5 transform hover:-translate-y-2 transition duration-500 w-full', 'placeholderClass' => 'mx-auto mb-3.5 transform hover:-translate-y-2 transition duration-500 w-full aspect-[4/3]'])
              @endif
              @if ($elements['link_2'])
              <x-pb::button :pb="$pb" :button="$data['link_2']" class="flex w-full px-3.5 py-5 font-medium text-(--b-background) tracking-tight rounded-lg transition duration-300 focus:ring-4 focus:ring-(--b-accent)"><x-slot:before><div class="inline-block mr-3"><svg width="27" height="27" viewbox="0 0 27 27" fill="none" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.5085 26.5561C20.7663 26.5561 26.6499 20.6725 26.6499 13.4148C26.6499 6.15701 20.7663 0.273438 13.5085 0.273438C6.25076 0.273438 0.367188 6.15701 0.367188 13.4148C0.367188 20.6725 6.25076 26.5561 13.5085 26.5561ZM19.5981 11.291C20.2396 10.6495 20.2396 9.6094 19.5981 8.9679C18.9566 8.3264 17.9165 8.3264 17.275 8.9679L11.8659 14.377L9.74206 12.2532C9.10056 11.6117 8.06048 11.6117 7.41898 12.2532C6.77748 12.8947 6.77748 13.9348 7.41898 14.5763L10.7043 17.8616C11.3458 18.5031 12.3859 18.5031 13.0274 17.8616L19.5981 11.291Z" fill="white"></path></svg></div></x-slot:before></x-pb::button>
              @endif
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
