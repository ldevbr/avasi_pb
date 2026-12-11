<div class="overflow-hidden overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="relative px-8 overflow-hidden rounded-3xl">
      <div class="relative z-10 md:max-w-7xl mx-auto">
        <div class="md:max-w-xl mb-10">
          @if ($elements['badge'] && filled($data['badge']))
          <span class="inline-block mb-5 text-sm text-(--b-accent) font-bold uppercase tracking-widest">{{ $data['badge'] }}</span>
          @endif
          <h2 class="font-heading text-4xl md:text-5xl lg:text-6xl text-(--b-heading) font-black tracking-tight">{{ $data['title'] }}</h2>
        </div>
        <div class="flex flex-wrap -m-3">
          @foreach ($data['questions'] as $item)
          <div class="w-full p-3">
            <div class="p-10 bg-(--b-surface) rounded-3xl">
              <div class="flex flex-wrap -m-2">
                <div class="w-full md:w-1/2 p-2">
                  <h3 class="font-heading text-xl text-(--b-heading) font-black">{{ $item['question'] }}</h3>
                </div>
                <div class="w-full md:w-1/2 p-2">
                  <p class="text-(--b-text) font-bold">{{ $item['answer'] }}</p>
                </div>
              </div>
            </div>
          </div>
          @endforeach
          </div>
      </div>
    </div>
  </div>
</div>
