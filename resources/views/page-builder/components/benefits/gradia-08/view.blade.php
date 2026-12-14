<div class="relative overflow-hidden overflow-x-clip">
  <div class="pb-container mb-12">
    <h2 class="pb-title mb-6 max-w-xl mx-auto text-center text-(--b-heading)">{{ $data['title'] }}</h2>
    @if ($elements['subtitle'] && filled($data['subtitle']))
    <p class="pb-lead mb-16 max-w-lg mx-auto text-center text-(--b-text)">{{ $data['subtitle'] }}</p>
    @endif
    <div class="flex flex-wrap -m-8">
      @foreach ($data['benefits'] as $item)
      <div class="w-full md:w-1/3 p-8"><div class="group">
          <div class="mb-9 overflow-hidden rounded-2xl">@include('page-builder.partials.image', ['image' => $item['image'], 'role' => 'photo', 'frame' => 'transform hover:scale-110 w-full transition ease-out duration-500 aspect-[4/3] max-h-[40rem]'])</div>
          <h3 class="pb-heading mb-4 text-(--b-heading) group-hover:underline">{{ $item['title'] }}</h3>
          <p class="mb-5 text-(--b-text)">{{ $item['text'] }}</p></div><div class="group inline-block font-heading font-medium text-(--b-heading) hover:text-(--b-heading) text-base overflow-hidden">
            <p class="mb-1">{{ $item['extra_text'] }}</p>
            <div class="w-full transform -translate-x-0 group-hover:translate-x-full h-0.5 transition ease-in-out duration-500"></div></div></div>
      @endforeach
      </div>
  </div>
</div>
