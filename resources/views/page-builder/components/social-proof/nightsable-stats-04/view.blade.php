<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="text-center">
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <span class="pb-lead inline-block mb-8 text-(--b-accent)">{{ $data['subtitle'] }}</span>
      @endif
      @if ($elements['items'] && filled($data['items']))
      <div class="flex flex-wrap -m-11">
        @foreach ($data['items'] as $item)
        <div class="w-full md:w-1/2 lg:w-1/4 p-11">
          <div class="text-center">
            <h3 class="pb-heading mb-1.5 text-(--b-heading)">{{ $item['title'] }}</h3>
            <p class="text-(--b-text)">{{ $item['text'] }}</p>
          </div>
        </div>
        @endforeach
        </div>
      @endif
    </div>
  </div>
</div>
