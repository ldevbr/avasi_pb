<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="max-w-3xl mx-auto mb-12 text-center">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="text-sm text-(--b-background) uppercase">{{ $data['badge'] }}</span>
      @endif
      <h2 class="mt-2 mb-4 text-4xl lg:text-5xl font-bold font-heading text-(--b-heading)">{{ $data['title'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <div class="max-w-2xl mx-auto">
        <p class="text-lg text-(--b-text) leading-loose">{{ $data['subtitle'] }}</p>
      </div>
      @endif
    </div>
    <div class="flex flex-wrap -m-4">
      @foreach ($data['logos'] as $item)
      <div class="w-full md:w-1/3 lg:w-1/6 p-4">
        <div class="bg-(--b-surface) rounded-lg py-12">
          @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => 'h-6 mx-auto', 'placeholderClass' => 'h-6 mx-auto h-8 w-28'])
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
