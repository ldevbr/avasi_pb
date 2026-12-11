<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="max-w-xl mx-auto mb-20 text-center">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="text-lg text-(--b-accent) font-bold">{{ $data['badge'] }}</span>
      @endif
      <h2 class="mt-8 text-5xl lg:text-6xl font-bold font-heading text-(--b-heading)">{{ $data['title'] }}</h2>
    </div>
    <div class="flex flex-wrap -m-4">
      @foreach ($data['logos'] as $item)
      <div class="w-full md:w-1/2 lg:w-1/5 p-4">
        <div class="flex w-full h-32 items-center justify-center bg-(--b-background) rounded-lg">
          @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => 'h-16', 'placeholderClass' => 'h-16 h-8 w-28'])
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
