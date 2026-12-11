<div class="overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap -m-8">
      <div class="w-full md:w-1/2 p-8">
        <div class="flex flex-col justify-between h-full max-w-xl">
          <div class="mb-16">
            @if ($elements['badge'] && filled($data['badge']))
            <span class="inline-block max-w-max mb-6 px-3 py-1.5 text-sm text-(--b-heading) uppercase tracking-tight font-semibold bg-(--b-surface) rounded-full relative">
@if ($elements['background'] && ($backgroundUrl = $pb->image($data['background'])))
<img src="{{ $backgroundUrl }}" alt="" class="absolute inset-0 size-full object-cover" aria-hidden="true">
<div class="absolute inset-0 bg-(--b-background)/60" aria-hidden="true"></div>
@endif{{ $data['badge'] }}</span>
            @endif
            <h2 class="font-heading text-6xl text-(--b-heading) tracking-tighter">{{ $data['title'] }}</h2>
          </div>
          <div>
            @if ($elements['subtitle'] && filled($data['subtitle']))
            <p class="mb-8 text-xl text-(--b-text) tracking-tight">{{ $data['subtitle'] }}</p>
            @endif
            @if ($elements['items'] && filled($data['items']))
            <ul class="flex flex-wrap -m-2.5">
              @foreach ($data['items'] as $item)
              <li class="flex items-center p-2.5">
                <div class="mr-3.5 inline-block">
                  <svg width="22" height="16" viewbox="0 0 22 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M2.25 9.25L7.25 14.25L19.75 1.75" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"></path>
                  </svg>
                </div>
                <p class="text-xl text-(--b-heading) tracking-tight">{{ $item['text'] }}</p>
              </li>
              @endforeach
              </ul>
            @endif
          </div>
        </div>
      </div>
      <div class="w-full md:w-1/2 p-8">
        <div class="md:max-w-md mx-auto md:mr-0 bg-(--b-accent) transform hover:-translate-y-2 rounded-2xl transition duration-500">
          <div class="p-12 pt-3 pr-3 bg-(--b-heading) rounded-2xl text-(--b-background)">
            @if ($elements['extra_text'] && filled($data['extra_text']))
            <div class="flex justify-end">
              <span class="inline-block mb-6 px-4 py-2 text-sm text-(--b-heading) tracking-tight font-medium bg-(--b-surface) rounded-full relative">
@if ($elements['background_2'] && ($background2Url = $pb->image($data['background_2'])))
<img src="{{ $background2Url }}" alt="" class="absolute inset-0 size-full object-cover" aria-hidden="true">
<div class="absolute inset-0 bg-(--b-background)/60" aria-hidden="true"></div>
@endif{{ $data['extra_text'] }}</span>
            </div>
            @endif
            <div class="pr-9">
              @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
              <h4 class="font-heading mb-6 text-6xl tracking-tighter text-(--b-heading)">{{ $data['extra_text_2'] }}</h4>
              @endif
              @foreach ($data['plans'] as $item)
              <p class="mb-3 text-3xl font-semibold">{{ $item['price'] }}</p>
              @endforeach
              </div>
          </div>
          <div class="p-12 pb-11">
            @if ($elements['items_2'] && filled($data['items_2']))
            <ul class="-m-1.5 mb-11">
              @foreach ($data['items_2'] as $item)
              <li class="flex items-center p-1.5">
                <div class="mr-3 inline-block">
                  <svg width="7" height="7" viewbox="0 0 7 7" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="3.5" cy="3.5" r="3.5" fill="white"></circle></svg>
                </div>
                <span class="text-(--b-button-text) font-medium tracking-tight">{{ $item['text'] }}</span>
              </li>
              @endforeach
              </ul>
            @endif
            @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary inline-block w-full mb-4 px-5 py-4 text-center font-semibold tracking-tight'])
            @if ($elements['note'] && filled($data['note']))
            <span class="text-sm text-(--b-button-text) tracking-tight">{{ $data['note'] }}</span>
            @endif
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
