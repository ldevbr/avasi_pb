<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="max-w-3xl mb-20">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="text-lg font-bold text-(--b-accent)">{{ $data['badge'] }}</span>
      @endif
      <h2 class="mt-8 text-6xl font-bold font-heading text-(--b-heading)">{{ $data['title'] }}</h2>
    </div>
    <div class="flex flex-wrap justify-center -m-4">
      @foreach ($data['logos'] as $item)
      <div class="w-1/2 md:w-1/3 lg:w-1/5 p-4">
        <div class="flex w-40 h-40 2xl:w-48 2xl:h-48 mx-auto items-center justify-center border border-(--b-text)/20 rounded-full">
          @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => 'h-16', 'placeholderClass' => 'h-16 h-8 w-28'])
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
