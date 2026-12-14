  @if ($elements['items'] && filled($data['items']))
  <div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-wrap -m-4">
      @foreach ($data['items'] as $item)
      <div class="w-full md:w-1/3 p-4">
        <div class="pb-card flex flex-col justify-end p-10 pt-20 lg:pt-40 bg-(--b-background) h-full border border-(--b-text)/20">
          <h2 class="text-(--b-heading)">{{ $item['text'] }}</h2>
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
  @endif
