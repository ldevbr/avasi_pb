<div class="overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="max-w-3xl text-center mx-auto mb-16">
      <h2 class="font-heading text-6xl text-(--b-heading) tracking-tighter">{{ $data['title'] }}</h2>
    </div>
    <div class="flex flex-wrap justify-center -m-8 mb-9">
      @foreach ($data['logos'] as $item)
      <div class="w-auto p-8">
        @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => '', 'placeholderClass' => 'h-8 w-28'])
      </div>
      @endforeach
      </div>
    @if ($elements['subtitle'] && filled($data['subtitle']))
    <p class="text-(--b-text) text-center tracking-tight">{{ $data['subtitle'] }}</p>
    @endif
  </div>
</div>
