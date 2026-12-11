<div class="relative overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto relative">
    <div class="max-w-5xl mx-auto mb-16 text-center">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="text-lg font-extrabold text-(--b-accent)">{{ $data['badge'] }}</span>
      @endif
      <h1 class="text-3xl md:text-4xl font-extrabold font-heading mt-4 mb-6 text-(--b-heading)">{{ $data['title'] }}</h1>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="text-xl font-extrabold leading-8">{{ $data['subtitle'] }}</p>
      @endif
    </div>
    @if ($elements['image'])
    @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'block w-full h-112 lg:h-156 mb-16 object-cover border-3 border-(--b-accent) rounded-2xl shadow-lg', 'placeholderClass' => 'block w-full h-112 lg:h-156 mb-16 object-cover border-3 border-(--b-accent) rounded-2xl shadow-lg'])
    @endif
    <div class="flex flex-wrap -mx-4">
      @foreach ($data['benefits'] as $item)
      <div class="w-full lg:w-1/3 px-4 mb-12 lg:mb-0">
        <div class="h-full max-w-md mx-auto py-12 px-8 bg-(--b-background) border-3 border-(--b-accent) shadow-md rounded-2xl text-center">
          @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'block mx-auto mb-4 w-full', 'placeholderClass' => 'block mx-auto mb-4 w-full aspect-[4/3]'])
          <h4 class="text-2xl font-extrabold mb-6 text-(--b-heading)">{{ $item['title'] }}</h4>
          <p class="text-lg font-extrabold leading-7">{{ $item['text'] }}</p>
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
