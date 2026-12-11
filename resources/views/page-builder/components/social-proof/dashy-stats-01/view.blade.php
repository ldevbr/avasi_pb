<div class="overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap -m-3">
      <div class="w-full sm:w-1/2 md:w-1/4 p-3">
        <div class="p-5 h-full text-center bg-(--b-background) rounded-lg">
          @if ($elements['items'] && filled($data['items']))
          @foreach ($data['items'] as $item)
          <p class="mb-4 text-sm text-(--b-text) font-medium">{{ $item['text'] }}</p>
          @endforeach
          @endif
          <h3 class="font-heading mb-1 text-4xl tracking-tight font-bold text-(--b-heading)">{{ $data['title'] }}</h3>
          </div>
      </div>
      <div class="w-full sm:w-1/2 md:w-1/4 p-3">
        <div class="p-5 h-full text-center bg-(--b-background) rounded-lg">
          @if ($elements['items_2'] && filled($data['items_2']))
          @foreach ($data['items_2'] as $item)
          <p class="mb-4 text-sm text-(--b-text) font-medium">{{ $item['text'] }}</p>
          @endforeach
          @endif
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <h3 class="font-heading mb-1 text-4xl tracking-tight font-bold text-(--b-heading)">{{ $data['subtitle'] }}</h3>
          @endif
          </div>
      </div>
      <div class="w-full sm:w-1/2 md:w-1/4 p-3">
        <div class="p-5 h-full text-center bg-(--b-background) rounded-lg">
          @if ($elements['items_3'] && filled($data['items_3']))
          @foreach ($data['items_3'] as $item)
          <p class="mb-4 text-sm text-(--b-text) font-medium">{{ $item['text'] }}</p>
          @endforeach
          @endif
          @if ($elements['extra_text'] && filled($data['extra_text']))
          <h3 class="font-heading mb-1 text-4xl tracking-tight font-bold text-(--b-heading)">{{ $data['extra_text'] }}</h3>
          @endif
          </div>
      </div>
      <div class="w-full sm:w-1/2 md:w-1/4 p-3">
        <div class="p-5 h-full text-center bg-(--b-background) rounded-lg">
          @if ($elements['items_4'] && filled($data['items_4']))
          @foreach ($data['items_4'] as $item)
          <p class="mb-4 text-sm text-(--b-text) font-medium">{{ $item['text'] }}</p>
          @endforeach
          @endif
          @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
          <h3 class="font-heading mb-1 text-4xl tracking-tight font-bold text-(--b-heading)">{{ $data['extra_text_2'] }}</h3>
          @endif
          </div>
      </div>
    </div>
  </div>
</div>
