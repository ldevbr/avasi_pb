<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="max-w-6xl mx-auto">
      <div class="flex flex-wrap items-center -mx-4">
        <div class="w-full lg:w-1/2 px-4 mb-16">
          <div class="max-w-lg">
            <h2 class="max-w-xs text-4xl font-black mb-8 text-(--b-heading)">{{ $data['title'] }}</h2>
            @if ($elements['subtitle'] && filled($data['subtitle']))
            <p class="text-lg font-bold">{{ $data['subtitle'] }}</p>
            @endif
          </div>
        </div>
        <div class="w-full lg:w-1/2 px-4">
          <div class="flex flex-wrap items-center -mx-4 -mb-8">
            @foreach ($data['logos'] as $item)
            <div class="w-full sm:w-1/2 md:w-1/3 px-4 mb-8">
              <div class="flex items-center justify-center px-6 h-36 bg-(--b-background) border-2 border-(--b-text)/20 shadow-sm rounded-md">
                @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => 'img-fluid', 'placeholderClass' => 'img-fluid h-8 w-28'])
              </div>
            </div>
            @endforeach
            </div>
        </div>
      </div>
    </div>
  </div>
</div>
