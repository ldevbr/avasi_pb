<div class="relative overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto relative">
    <div class="max-w-3xl mx-auto text-center mb-16">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="text-lg font-extrabold text-(--b-accent)">{{ $data['badge'] }}</span>
      @endif
      <h1 class="text-3xl md:text-4xl font-extrabold font-heading mt-4 mb-6 text-(--b-heading)">{{ $data['title'] }}</h1>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="text-xl font-extrabold leading-8">{{ $data['subtitle'] }}</p>
      @endif
    </div>
    @if ($elements['stats'] && filled($data['stats']))
    <div class="flex flex-wrap -mx-4 -mb-8">
      @foreach ($data['stats'] as $item)
      <div class="w-full md:w-1/2 lg:w-1/4 px-4 mb-8">
        <div class="flex items-center justify-center h-44 p-6 bg-(--b-background) border-3 border-(--b-accent) rounded-2xl shadow-md text-center">
          <div>
            <h3 class="text-3xl sm:text-4xl font-extrabold mb-3 text-(--b-heading)">{{ $item['value'] }}</h3>
            <h4 class="text-xl font-extrabold text-(--b-heading)">{{ $item['label'] }}</h4>
          </div>
        </div>
      </div>
      @endforeach
      </div>
    @endif
  </div>
</div>
