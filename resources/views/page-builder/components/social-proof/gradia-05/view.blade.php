<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <h2 class="pb-title mb-16 text-(--b-heading) text-center">{{ $data['title'] }}</h2>
    <div class="flex flex-wrap justify-center items-center -m-10 pb-10 border-b border-(--b-text)/20">
      @foreach ($data['logos'] as $item)
      <div class="w-auto p-10">@include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'h-10 w-32'])</div>
      @endforeach
      </div>
    <div class="mt-24 max-w-2xl mx-auto text-center">
      <div class="flex items-center justify-center -m-1 mb-10"></div>
      @if ($elements['items'] && filled($data['items']))
      @foreach ($data['items'] as $item)
      <p class="mb-5 text-(--b-text)">{{ $item['text'] }}</p>
      @endforeach
      @endif
      </div>
  </div>
</div>
