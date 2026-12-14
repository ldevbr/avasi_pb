  @if ($elements['items'] && filled($data['items']))
  <div class="overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-wrap -m-4">
      @foreach ($data['items'] as $item)
      <div class="w-full lg:w-1/2 p-4">
        <div class="pb-card p-6 bg-(--b-background)">
          <h3 class="text-(--b-heading)">{{ $item['text'] }}</h3>
          <div class=""></div>
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
  @endif
