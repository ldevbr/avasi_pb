<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="relative px-8 overflow-hidden rounded-3xl">
      <div class="pb-container relative z-10">
        <div class="md:max-w-xl mb-10">
          @if ($elements['badge'] && filled($data['badge']))
          <span class="pb-eyebrow inline-block mb-5 text-(--b-accent)">{{ $data['badge'] }}</span>
          @endif
          <h2 class="pb-title text-(--b-heading)">{{ $data['title'] }}</h2>
        </div>
        <div class="flex flex-wrap -m-3">
          @foreach ($data['questions'] as $item)
          <div class="w-full p-3">
            <div class="pb-card p-10 bg-(--b-surface)">
              <div class="flex flex-wrap -m-2">
                <div class="w-full md:w-1/2 p-2">
                  <h3 class="pb-heading text-(--b-heading)">{{ $item['question'] }}</h3>
                </div>
                <div class="w-full md:w-1/2 p-2">
                  <p class="text-(--b-text)">{{ $item['answer'] }}</p>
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
