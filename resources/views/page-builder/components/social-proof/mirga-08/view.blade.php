<div class="overflow-x-clip">
  <div class="container mx-auto px-4">
    @if ($elements['subtitle'] && filled($data['subtitle']))
    <p class="text-xl font-medium mb-14 text-center tracking-tight">{{ $data['subtitle'] }}</p>
    @endif
    <div class="flex flex-wrap items-center justify-center -m-8 mb-8">
      @foreach ($data['logos'] as $item)
      <div class="w-auto p-8">
        @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => 'h-9 mix-blend-multiply', 'placeholderClass' => 'h-9 mix-blend-multiply h-8 w-28'])
      </div>
      @endforeach
      </div>
    <div class="flex flex-wrap items-center justify-center -m-8">
      @foreach ($data['logos_2'] as $item)
      <div class="w-auto p-8">
        @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'h-9 mix-blend-multiply', 'placeholderClass' => 'h-9 mix-blend-multiply w-full'])
      </div>
      @endforeach
      </div>
  </div>
</div>
