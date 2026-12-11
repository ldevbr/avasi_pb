  @if ($elements['items'] && filled($data['items']))
  <div class="overflow-hidden overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="flex flex-wrap -m-8">
      @foreach ($data['items'] as $item)
      <div class="w-full md:w-1/3 p-8">
        <p class="text-3xl sm:text-4xl xl:text-5xl text-(--b-heading)">{{ $item['text'] }}</p>
      </div>
      @endforeach
      </div>
  </div>
</div>
  @endif
