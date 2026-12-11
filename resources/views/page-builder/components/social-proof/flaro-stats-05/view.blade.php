<div class="relative overflow-hidden overflow-x-clip">
  <div class="relative z-10 container px-4 mx-auto">
    <div class="mb-24 border-b border-(--b-text)/10">
      <h2 class="pb-24 text-6xl md:text-8xl xl:text-9xl text-(--b-heading) font-bold tracking-px-n leading-none md:max-w-3xl">{{ $data['title'] }}</h2>
    </div>
    @if ($elements['items'] && filled($data['items']))
    <div class="flex flex-wrap -m-8">
      @foreach ($data['items'] as $item)
      <div class="w-full md:w-1/3 p-8">
        <p class="mb-6 text-(--b-heading) font-semibold leading-normal">{{ $item['title'] }}</p>
        <h3 class="mb-4 text-6xl md:text-8xl xl:text-9xl text-(--b-heading) font-bold tracking-px-n leading-none">{{ $item['text'] }}</h3>
        <p class="text-(--b-text) font-medium leading-relaxed md:w-56">{{ $item['extra_text'] }}</p>
      </div>
      @endforeach
      </div>
    @endif
  </div>
</div>
