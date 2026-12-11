<div class="relative overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <h1 class="text-(--b-heading) font-heading font-semibold text-4xl md:text-5xl mb-6">{{ $data['title'] }}</h1>
    @if ($elements['subtitle'] && filled($data['subtitle']))
    <p class="text-(--b-text) text-lg mb-10">{{ $data['subtitle'] }}</p>
    @endif
    <div class="flex flex-wrap">
      <div class="w-full lg:w-1/2 p-4">
        @foreach ($data['benefits'] as $item)
        <div class="flex items-center flex-wrap gap-4 mb-10">
          <div>
            <h2 class="text-(--b-heading) font-heading font-semibold text-5xl mb-3 flex items-center gap-2">{{ $item['title'] }}</h2>
            <div class="w-14 h-1 bg-(--b-accent)"></div>
          </div>
          <p class="text-(--b-text) font-semibold max-w-md">{{ $item['text'] }}</p>
        </div>
        @endforeach
        @if ($elements['extra_text'] && filled($data['extra_text']))
        <p class="text-(--b-heading) leading-7">{{ $data['extra_text'] }}</p>
        @endif
      </div>
      @if ($elements['image'])
      <div class="w-full lg:w-1/2 p-4">
        @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'rounded-xl lg:ml-auto h-full object-cover', 'placeholderClass' => 'rounded-xl lg:ml-auto h-full object-cover w-full'])
      </div>
      @endif
    </div>
  </div>
</div>
