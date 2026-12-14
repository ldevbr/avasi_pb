  @if ($elements['items'] && filled($data['items']))
  <div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-wrap -m-8">
      @foreach ($data['items'] as $item)
      <div class="w-full md:w-1/3 p-8">
        <p class="text-(--b-heading)">{{ $item['text'] }}</p>
      </div>
      @endforeach
      </div>
  </div>
</div>
  @endif
