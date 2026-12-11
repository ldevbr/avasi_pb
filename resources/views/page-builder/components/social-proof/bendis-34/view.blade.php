<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="max-w-2xl mx-auto mb-10 text-center">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="text-(--b-accent) uppercase tracking-widest">{{ $data['badge'] }}</span>
      @endif
      <h2 class="mt-5 mb-5 max-w-xl mx-auto text-center text-3xl text-(--b-heading) font-bold font-heading">{{ $data['title'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="text-lg text-(--b-heading)">{{ $data['subtitle'] }}</p>
      @endif
    </div>
    <div class="flex flex-wrap items-center -m-4">
      @foreach ($data['logos'] as $item)
      <div class="w-full md:w-1/3 lg:w-1/6 p-4">
        <div class="py-16 bg-(--b-accent)">
          @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => 'h-6 mx-auto', 'placeholderClass' => 'h-6 mx-auto h-8 w-28'])
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
