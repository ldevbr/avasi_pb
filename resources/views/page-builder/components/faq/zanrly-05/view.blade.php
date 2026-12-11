<div class="overflow-hidden overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="md:max-w-lg mb-10">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="inline-block mb-5 text-sm text-(--b-accent) font-bold uppercase tracking-widest">{{ $data['badge'] }}</span>
      @endif
      <h2 class="font-heading text-4xl md:text-5xl lg:text-6xl text-(--b-heading) font-black tracking-tight">{{ $data['title'] }}</h2>
    </div>
    <div class="flex flex-wrap -m-4">
      @foreach ($data['questions'] as $item)
      <div class="w-full md:w-1/2 p-4">
        <div class="flex flex-col justify-between p-10 h-full bg-(--b-background) rounded-3xl">
          <div class="flex-initial mb-8 md:mb-36">
            <h3 class="font-heading text-xl text-(--b-heading) font-black">{{ $item['question'] }}</h3>
          </div>
          <div class="flex-initial">
            <p class="text-(--b-text) font-bold">{{ $item['answer'] }}</p>
          </div>
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
