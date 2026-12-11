<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap -m-3">
      <div class="w-full md:w-1/2 xl:w-1/4 p-3">
        <div class="p-8 bg-(--b-background) border border-(--b-text)/20 rounded-md">
          <h2 class="font-semibold text-2xl text-(--b-heading) tracking-tighter">{{ $data['title'] }}</h2>
          @if ($elements['items'] && filled($data['items']))
          @foreach ($data['items'] as $item)
          <p class="mb-8 text-xs font-medium text-(--b-text)">{{ $item['text'] }}</p>
          @endforeach
          @endif
          <div class="relative h-1 mb-4 bg-(--b-surface) rounded-md">
          </div>
          </div>
      </div>
      <div class="w-full md:w-1/2 xl:w-1/4 p-3">
        <div class="p-8 bg-(--b-background) border border-(--b-text)/20 rounded-md">
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <h2 class="font-semibold text-2xl text-(--b-heading) tracking-tighter">{{ $data['subtitle'] }}</h2>
          @endif
          @if ($elements['items_2'] && filled($data['items_2']))
          @foreach ($data['items_2'] as $item)
          <p class="mb-8 text-xs font-medium text-(--b-text)">{{ $item['text'] }}</p>
          @endforeach
          @endif
          <div class="relative h-1 mb-4 bg-(--b-surface) rounded-md">
          </div>
          </div>
      </div>
      <div class="w-full md:w-1/2 xl:w-1/4 p-3">
        <div class="p-8 bg-(--b-background) border border-(--b-text)/20 rounded-md">
          @if ($elements['extra_text'] && filled($data['extra_text']))
          <h2 class="font-semibold text-2xl text-(--b-heading) tracking-tighter">{{ $data['extra_text'] }}</h2>
          @endif
          @if ($elements['items_3'] && filled($data['items_3']))
          @foreach ($data['items_3'] as $item)
          <p class="mb-8 text-xs font-medium text-(--b-text)">{{ $item['text'] }}</p>
          @endforeach
          @endif
          <div class="relative h-1 mb-4 bg-(--b-surface) rounded-md">
          </div>
          </div>
      </div>
      <div class="w-full md:w-1/2 xl:w-1/4 p-3">
        <div class="p-8 bg-(--b-background) border border-(--b-text)/20 rounded-md">
          @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
          <h2 class="font-semibold text-2xl text-(--b-heading) tracking-tighter">{{ $data['extra_text_2'] }}</h2>
          @endif
          @if ($elements['items_4'] && filled($data['items_4']))
          @foreach ($data['items_4'] as $item)
          <p class="mb-8 text-xs font-medium text-(--b-text)">{{ $item['text'] }}</p>
          @endforeach
          @endif
          <div class="relative h-1 mb-4 bg-(--b-surface) rounded-md">
          </div>
          </div>
      </div>
    </div>
  </div>
</div>
