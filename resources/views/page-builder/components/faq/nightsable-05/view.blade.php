<div class="overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="mb-16 md:max-w-2xl text-center mx-auto">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="inline-block mb-4 text-sm text-(--b-accent) font-medium tracking-tighter">{{ $data['badge'] }}</span>
      @endif
      <h2 class="font-heading text-7xl lg:text-8xl text-(--b-heading) tracking-7xl lg:tracking-8xl">{{ $data['title'] }}</h2>
    </div>
    <div class="flex flex-wrap -m-5">
      @foreach ($data['questions'] as $item)
      <div class="w-full md:w-1/2 lg:w-1/3 p-5">
        <h3 class="mb-4 text-2xl text-(--b-heading) tracking-2xl">{{ $item['question'] }}</h3>
        <p class="text-(--b-heading)/60">{{ $item['answer'] }}</p>
      </div>
      @endforeach
      </div>
  </div>
</div>
