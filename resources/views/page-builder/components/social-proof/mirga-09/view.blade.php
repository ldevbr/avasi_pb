<div class="relative overflow-hidden overflow-x-clip">
  <div class="container mx-auto px-4">
    @if ($elements['subtitle'] && filled($data['subtitle']))
    <p class="text-xl font-medium mb-14 text-center tracking-tight">{{ $data['subtitle'] }}</p>
    @endif
    <div class="flex items-center justify-center gap-28 absolute left-0 right-0">
      @foreach ($data['logos'] as $item)
      @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => 'h-9 mx-auto mix-blend-multiply', 'placeholderClass' => 'h-9 mx-auto mix-blend-multiply h-8 w-28'])
      @endforeach
      </div>
  </div>
</div>
