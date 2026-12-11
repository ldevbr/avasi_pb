<div class="overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="max-w-xl text-center mx-auto mb-20">
      <p class="text-3xl font-semibold text-(--b-text)">{{ $data['title'] }}</p>
    </div>
    <div class="max-w-2xl mx-auto mb-16">
      <div class="flex flex-wrap justify-center -m-5">
        @foreach ($data['logos'] as $item)
        <div class="w-auto p-5">
          @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => '', 'placeholderClass' => 'h-8 w-28'])
        </div>
        @endforeach
        </div>
    </div>
    @if ($elements['subtitle'] && filled($data['subtitle']))
    <p class="text-(--b-text) text-center">{{ $data['subtitle'] }}</p>
    @endif
  </div>
</div>
