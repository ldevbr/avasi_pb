<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="mb-16 text-center">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="pb-eyebrow text-(--b-heading)">{{ $data['badge'] }}</span>
      @endif
      <h2 class="pb-title mt-2 text-(--b-heading)">{{ $data['title'] }}</h2>
    </div>
    <div class="flex flex-wrap -mx-4 -mb-12">
      @foreach ($data['questions'] as $item)
      <div class="w-full md:w-1/2 lg:w-1/3 px-4 mb-12">
        <div class="pb-card relative pt-12 px-6 pb-6 bg-(--b-heading) text-(--b-background)">
          <span class="absolute top-0 left-0 ml-8 -mt-8 flex justify-center items-center w-16 h-16 rounded-full bg-(--b-surface)">
            <span class="pb-heading flex items-center justify-center w-8 h-8 bg-(--b-heading) text-(--b-background) rounded-full">{{ $item['question'] }}</span>
          </span>
          <h3 class="mb-4 text-(--b-background)">{{ $item['extra_text'] }}</h3>
          <p class="text-(--b-background)">{{ $item['answer'] }}</p>
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
