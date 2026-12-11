<div class="overflow-hidden overflow-x-clip">
  <div class="container mx-auto px-4">
    <p class="mb-16 font-heading font-semibold text-6xl sm:text-7xl text-(--b-heading) text-center">{{ $data['title'] }}</p>
    <div class="flex flex-wrap justify-center items-center -m-10 pb-10 border-b border-(--b-text)/20">
      @foreach ($data['logos'] as $item)
      <div class="w-auto p-10">@include('page-builder.partials.image', ['image' => $item['logo'], 'class' => '', 'placeholderClass' => 'h-8 w-28'])</div>
      @endforeach
      </div>
    <div class="mt-24 max-w-2xl mx-auto text-center">
      <div class="flex items-center justify-center -m-1 mb-10"></div>
      @if ($elements['items'] && filled($data['items']))
      @foreach ($data['items'] as $item)
      <p class="mb-5 text-xl text-(--b-text)">{{ $item['text'] }}</p>
      @endforeach
      @endif
      </div>
  </div>
</div>
