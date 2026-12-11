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
    <div class="flex flex-wrap -mx-4 items-center">
      @if ($elements['stats'] && filled($data['stats']))
      <div class="w-full xl:w-1/2 px-4 mb-14 xl:mb-0">
        <div class="flex flex-wrap -mx-2 -mb-8">
          @foreach ($data['stats'] as $item)
          <div class="w-full md:w-1/2 px-4 mb-8">
            <div class="flex flex-col items-center justify-center p-6 bg-(--b-background) border-3 border-(--b-accent) rounded-2xl shadow-md text-center">
              <div>
                <h3 class="text-3xl sm:text-4xl font-extrabold mb-3 text-(--b-heading)">{{ $item['value'] }}</h3>
                <h4 class="text-xl font-extrabold mb-4 text-(--b-heading)">{{ $item['label'] }}</h4>
                <p class="text-(--b-accent) font-extrabold">{{ $item['extra_text'] }}</p>
              </div>
            </div>
          </div>
          @endforeach
          </div>
      </div>
      @endif
      @if ($elements['image'])
      <div class="w-full xl:w-1/2 px-4">
        @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'block w-full h-128 object-cover border-3 border-(--b-accent) rounded-2xl shadow-md', 'placeholderClass' => 'block w-full h-128 object-cover border-3 border-(--b-accent) rounded-2xl shadow-md'])
      </div>
      @endif
    </div>
  </div>
</div>
