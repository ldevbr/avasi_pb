<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="relative p-8 md:p-12 text-center rounded-2xl">
      <div class="pb-card flex items-center justify-center mx-auto w-24 h-24 mb-6 bg-(--b-background) shadow-xs">
      </div>
      <h2 class="pb-title text-(--b-heading)">{{ $data['title'] }}</h2>
      @if ($elements['items'] && filled($data['items']))
      @foreach ($data['items'] as $item)
      <p class="mb-10 text-(--b-text)">{{ $item['text'] }}</p>
      @endforeach
      @endif
      @if ($elements['items_2'] && filled($data['items_2']))
      <div class="sm:w-80 sm:mx-auto">
        @foreach ($data['items_2'] as $item)
        <div class="flex items-start md:items-center justify-between pb-4 mb-4 border-b border-(--b-text)/20">
          <div class="flex">
            <h3 class="pb-heading text-(--b-heading)">{{ $item['title'] }}</h3>
          </div>
          <p class="text-sm text-right text-(--b-text)">{{ $item['text'] }}</p>
        </div>
        @endforeach
        </div>
      @endif
      <div class="w-full sm:mx-auto sm:w-80">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn w-full'])</div>
    </div>
  </div>
</div>
