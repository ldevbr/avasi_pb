<div class="relative overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="max-w-2xl mx-auto">
      <div class="flex flex-wrap justify-center -m-4">
        @if ($elements['image'])
        <div class="w-auto p-4">
          @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'w-full', 'placeholderClass' => 'w-full aspect-[4/3]'])
        </div>
        @endif
        <div class="flex-1 p-4">
          <h3 class="mb-8 text-3xl font-semibold text-(--b-heading)">{{ $data['title'] }}</h3>
          @if ($elements['items'] && filled($data['items']))
          @foreach ($data['items'] as $item)
          <p class="mb-0.5 text-xl font-semibold tracking-tight">{{ $item['text'] }}</p>
          @endforeach
          @endif
          </div>
      </div>
    </div>
  </div>
</div>
