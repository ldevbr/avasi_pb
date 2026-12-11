<div class="overflow-hidden overflow-x-clip">
  <div class="container mx-auto px-4">
    @if ($elements['badge'] && filled($data['badge']))
    <span class="inline-block mb-5 text-sm text-(--b-accent) font-bold uppercase tracking-widest">{{ $data['badge'] }}</span>
    @endif
    <h2 class="font-heading mb-12 text-4xl text-(--b-heading) font-black tracking-tight">{{ $data['title'] }}</h2>
    <div class="flex flex-wrap -m-4">
      @foreach ($data['benefits'] as $item)
      <div class="w-full md:w-1/2 p-4">
        <div class="p-8 md:p-16 text-center h-full bg-(--b-background) border border-(--b-text)/20 rounded-3xl">
          @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'mb-8 mx-auto w-full', 'placeholderClass' => 'mb-8 mx-auto w-full aspect-[4/3]'])
          <h3 class="font-heading mb-7 text-4xl text-(--b-heading) font-black tracking-tight">{{ $item['title'] }}</h3>
          <p class="text-xl font-bold">{{ $item['text'] }}</p>
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
