<div class="overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="mb-20 md:max-w-4xl text-center mx-auto">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="inline-block mb-4 text-sm text-(--b-accent) font-medium tracking-tighter">{{ $data['badge'] }}</span>
      @endif
      <h2 class="font-heading mb-8 text-7xl lg:text-8xl text-(--b-heading) tracking-7xl lg:tracking-8xl">{{ $data['title'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="text-(--b-text) md:max-w-2xl mx-auto">{{ $data['subtitle'] }}</p>
      @endif
    </div>
    <div class="md:max-w-4xl mx-auto">
      <div class="flex flex-wrap items-center justify-center -m-6 mb-6">
        @foreach ($data['logos'] as $item)
        <div class="w-auto p-6">
          @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => '', 'placeholderClass' => 'h-8 w-28'])
        </div>
        @endforeach
        </div>
      @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'flex justify-center text-(--b-heading) mx-auto font-medium underline'])
    </div>
  </div>
</div>
