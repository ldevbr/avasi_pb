<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="mb-16 md:max-w-2xl text-center mx-auto">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="pb-eyebrow inline-block mb-4 text-(--b-accent)">{{ $data['badge'] }}</span>
      @endif
      <h2 class="pb-title text-(--b-heading)">{{ $data['title'] }}</h2>
    </div>
    <div class="flex flex-wrap -m-5">
      @foreach ($data['questions'] as $item)
      <div class="w-full md:w-1/2 lg:w-1/3 p-5">
        <h3 class="pb-heading mb-4 text-(--b-heading)">{{ $item['question'] }}</h3>
        <p class="text-(--b-heading)/60">{{ $item['answer'] }}</p>
      </div>
      @endforeach
      </div>
  </div>
</div>
