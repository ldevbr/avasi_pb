<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="max-w-6xl mx-auto">
      <div class="max-w-2xl mx-auto mb-14 text-center">
        @if ($elements['badge'] && filled($data['badge']))
        <span class="inline-block mb-4 text-sm font-black text-(--b-accent)">{{ $data['badge'] }}</span>
        @endif
        <h2 class="text-4xl font-black text-(--b-heading) mb-8">{{ $data['title'] }}</h2>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="text-lg font-bold text-(--b-heading)">{{ $data['subtitle'] }}</p>
        @endif
      </div>
      <div class="flex flex-wrap items-center -mx-4 -mb-8">
        @foreach ($data['logos'] as $item)
        <div class="w-full sm:w-1/2 lg:w-1/3 xl:w-1/6 px-4 mb-8">
          <div class="flex items-center justify-center px-6 h-36 bg-(--b-heading) border-2 border-(--b-background)/20 shadow-sm rounded-md text-(--b-background)">
            @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => 'img-fluid', 'placeholderClass' => 'img-fluid h-8 w-28'])
          </div>
        </div>
        @endforeach
        </div>
    </div>
  </div>
</div>
