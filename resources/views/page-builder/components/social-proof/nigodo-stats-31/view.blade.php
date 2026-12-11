<div class="relative overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto relative">
    <div class="flex flex-wrap -mx-4 items-center">
      <div class="w-full lg:w-1/2 px-4 mb-20 lg:mb-0">
        <div class="max-w-lg mb-12">
          @if ($elements['badge'] && filled($data['badge']))
          <span class="text-lg font-extrabold text-(--b-accent)">{{ $data['badge'] }}</span>
          @endif
          <h1 class="text-3xl md:text-4xl font-extrabold font-heading mt-4 mb-6 text-(--b-heading)">{{ $data['title'] }}</h1>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="text-xl font-extrabold leading-8">{{ $data['subtitle'] }}</p>
          @endif
        </div>
        @if ($elements['stats'] && filled($data['stats']))
        <div class="flex flex-wrap -mx-4">
          @foreach ($data['stats'] as $item)
          <div class="w-full md:w-1/2 px-4 mb-20 text-center">
            <h3 class="text-4xl xl:text-5xl font-extrabold mb-3 text-(--b-heading)">{{ $item['value'] }}</h3>
            <h4 class="text-xl md:text-2xl font-extrabold text-(--b-heading)">{{ $item['label'] }}</h4>
          </div>
          @endforeach
          </div>
        @endif
      </div>
      @if ($elements['image'])
      <div class="w-full lg:w-1/2 px-4">
        @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'block w-full h-full object-cover border-3 border-(--b-accent) rounded-2xl shadow-md', 'placeholderClass' => 'block w-full h-full object-cover border-3 border-(--b-accent) rounded-2xl shadow-md'])
      </div>
      @endif
    </div>
  </div>
</div>
