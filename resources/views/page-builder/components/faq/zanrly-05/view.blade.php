<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="md:max-w-lg mb-10">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="pb-eyebrow inline-block mb-5 text-(--b-accent)">{{ $data['badge'] }}</span>
      @endif
      <h2 class="pb-title text-(--b-heading)">{{ $data['title'] }}</h2>
    </div>
    <div class="flex flex-wrap -m-4">
      @foreach ($data['questions'] as $item)
      <div class="w-full md:w-1/2 p-4">
        <div class="pb-card flex flex-col justify-between p-10 h-full bg-(--b-background)">
          <div class="flex-initial mb-8 md:mb-36">
            <h3 class="pb-heading text-(--b-heading)">{{ $item['question'] }}</h3>
          </div>
          <div class="flex-initial">
            <p class="text-(--b-text)">{{ $item['answer'] }}</p>
          </div>
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
