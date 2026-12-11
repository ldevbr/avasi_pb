<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="relative p-8 md:p-12 text-center rounded-2xl">
      <div class="flex items-center justify-center mx-auto w-24 h-24 mb-6 bg-(--b-background) rounded-4xl shadow-xs">
      </div>
      <h2 class="text-xl font-heading font-medium leading-10 text-(--b-heading)">{{ $data['title'] }}</h2>
      @if ($elements['items'] && filled($data['items']))
      @foreach ($data['items'] as $item)
      <p class="mb-10 text-(--b-text) font-heading leading-6">{{ $item['text'] }}</p>
      @endforeach
      @endif
      @if ($elements['items_2'] && filled($data['items_2']))
      <div class="sm:w-80 sm:mx-auto">
        @foreach ($data['items_2'] as $item)
        <div class="flex items-start md:items-center justify-between pb-4 mb-4 border-b border-(--b-text)/20">
          <div class="flex">
            <h3 class="text-sm font-medium tracking-tighter text-(--b-heading)">{{ $item['title'] }}</h3>
          </div>
          <p class="text-right text-sm text-(--b-text) font-heading">{{ $item['text'] }}</p>
        </div>
        @endforeach
        </div>
      @endif
      <div class="w-full sm:mx-auto sm:w-80">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn block py-4 px-7 w-full text-lg leading-3 font-medium tracking-tighter font-heading text-center'])</div>
    </div>
  </div>
</div>
