<div class="overflow-hidden overflow-x-clip">
  <div class="container mx-auto px-4">
    @if ($elements['subtitle'] && filled($data['subtitle']))
    <p class="mb-16 text-2xl text-(--b-heading) text-center">{{ $data['subtitle'] }}</p>
    @endif
    <div class="flex flex-wrap justify-center -m-10">
      @foreach ($data['logos'] as $item)
      <div class="w-auto p-10">@include('page-builder.partials.image', ['image' => $item['logo'], 'class' => '', 'placeholderClass' => 'h-8 w-28'])</div>
      @endforeach
      </div>
  </div>
</div>
