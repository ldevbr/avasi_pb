<div class="overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="mb-14 p-11 rounded-2xl relative">
      @if ($elements['background'] && ($backgroundUrl = $pb->image($data['background'])))
      <img src="{{ $backgroundUrl }}" alt="" class="absolute inset-0 size-full object-cover" aria-hidden="true">
      <div class="absolute inset-0 bg-(--b-background)/60" aria-hidden="true"></div>
      @endif
      <div class="flex flex-wrap items-center -m-8 relative">
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <div class="w-full md:w-1/2 p-8">
          <h2 class="font-heading text-6xl text-(--b-heading) tracking-tighter">{{ $data['subtitle'] }}</h2>
        </div>
        @endif
        <div class="w-full md:w-1/2 p-8">
          <div class="flex flex-wrap md:justify-end">
            <div class="auto">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary inline-block px-5 py-4 font-semibold tracking-tight'])</div>
          </div>
        </div>
      </div>
    </div>
    @if ($elements['items'] && filled($data['items']))
    <div class="flex flex-wrap justify-between -m-8">
      @foreach ($data['items'] as $item)
      <div class="w-auto p-8">
        <h3 class="mb-7 text-(--b-heading) font-semibold tracking-tight">{{ $item['text'] }}</h3>
        @if ($elements['menu'])
        <ul>
          @foreach ($pb->menu($data['menu']) as $link)
          <li class="mb-6 text-(--b-heading) tracking-tight"><a href="{{ $link['href'] ?? '#' }}" class="text-(--b-heading) hover:text-(--b-text) tracking-tight transition duration-200" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a></li>
          @endforeach
          </ul>
        @endif
      </div>
      @endforeach
      </div>
    @endif
  </div>
</div>
