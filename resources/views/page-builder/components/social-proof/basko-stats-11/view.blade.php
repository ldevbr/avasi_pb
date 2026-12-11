<div class="overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="pb-16 border-b border-(--b-text)/40">
      <div class="max-w-2xl mx-auto text-center">
        @if ($elements['badge'] && filled($data['badge']))
        <span class="inline-block mb-7 px-3 py-1.5 text-sm text-(--b-heading) uppercase tracking-tight font-semibold bg-(--b-surface) rounded-full relative">
@if ($elements['background'] && ($backgroundUrl = $pb->image($data['background'])))
<img src="{{ $backgroundUrl }}" alt="" class="absolute inset-0 size-full object-cover" aria-hidden="true">
<div class="absolute inset-0 bg-(--b-background)/60" aria-hidden="true"></div>
@endif{{ $data['badge'] }}</span>
        @endif
        <h2 class="font-heading text-6xl text-(--b-heading) tracking-tighter leading-tight">{{ $data['title'] }}</h2>
      </div>
    </div>
    @if ($elements['items'] && filled($data['items']))
    <div class="pt-16">
      <div class="flex flex-wrap -m-10 2xl:-m-16">
        @foreach ($data['items'] as $item)
        <div class="w-full md:w-1/2 lg:w-1/4 p-10 2xl:p-16">
          <div class="inline-block">
            <h3 class="font-heading mb-4 inline-block text-6xl text-(--b-heading) tracking-tighter">{{ $item['title'] }}</h3>
            <p class="text-(--b-text) font-medium tracking-tight">{{ $item['text'] }}</p>
          </div>
        </div>
        @endforeach
        </div>
    </div>
    @endif
  </div>
</div>
