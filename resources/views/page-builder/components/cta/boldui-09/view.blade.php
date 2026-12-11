<div class="overflow-hidden overflow-x-clip">
  <div class="flex flex-wrap -mx-4">
    <div class="w-full md:w-1/2 lg:w-2/3 px-4">
      <div class="h-64 md:h-full flex items-center justify-end rounded-r-full bg-no-repeat bg-cover relative">
@if ($elements['background'] && ($backgroundUrl = $pb->image($data['background'])))
<img src="{{ $backgroundUrl }}" alt="" class="absolute inset-0 size-full object-cover" aria-hidden="true">
<div class="absolute inset-0 bg-(--b-background)/60" aria-hidden="true"></div>
@endif
      </div>
    </div>
    <div class="w-full md:w-1/2 lg:w-1/3 px-4 self-center">
      <div class="px-4 py-20 lg:py-40">
        <h2 class="mb-6 text-2xl text-(--b-heading) uppercase font-heading">{{ $data['title'] }}</h2>
        @if ($elements['items'] && filled($data['items']))
        <ul class="mb-8 text-lg text-(--b-text)">
          @foreach ($data['items'] as $item)
          <li>
            <span class="inline-block h-1 w-1 mr-2 bg-(--b-surface) rounded-full align-middle"></span>
            <span>{{ $item['text'] }}</span>
          </li>
          @endforeach
          </ul>
        @endif
        <x-pb::button :pb="$pb" :button="$data['button']" class="pb-btn inline-flex items-center py-4 px-6 transform"><x-slot:before><svg class="mr-3" width="16" height="9" viewbox="0 0 16 9" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12.01 3.16553H0V5.24886H12.01V8.37386L16 4.20719L12.01 0.0405273V3.16553Z" fill="black"></path></svg></x-slot:before></x-pb::button>
      </div>
    </div>
  </div>
</div>
