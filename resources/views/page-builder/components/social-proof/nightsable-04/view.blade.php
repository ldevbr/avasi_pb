<div class="overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    @if ($elements['subtitle'] && filled($data['subtitle']))
    <p class="mb-10 text-(--b-text) text-center">{{ $data['subtitle'] }}</p>
    @endif
    <div class="container px-4 mx-auto">
      <div class="flex flex-wrap items-center justify-center -m-6">
        @foreach ($data['logos'] as $item)
        <div class="w-auto p-6">
          @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => '', 'placeholderClass' => 'h-8 w-28'])
        </div>
        @endforeach
        </div>
    </div>
  </div>
</div>
