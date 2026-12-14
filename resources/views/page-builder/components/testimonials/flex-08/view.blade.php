<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="mb-16">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="pb-eyebrow inline-block py-px px-2 mb-4 text-(--b-accent) bg-(--b-accent)/10 rounded-full">{{ $data['badge'] }}</span>
      @endif
      <h2 class="pb-title mb-4 text-(--b-heading)">{{ $data['title'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="pb-lead text-(--b-text)">{{ $data['subtitle'] }}</p>
      @endif
    </div>
    <div class="flex flex-wrap -mx-4">
      @foreach ($data['testimonials'] as $item)
      <div class="w-full md:w-1/2 lg:w-1/3 px-4 mb-8">
        <div class="pb-card flex flex-col h-full p-8 bg-(--b-surface) shadow-md">
          <h3 class="pb-quote pb-14 mb-auto text-(--b-heading)">{{ $item['quote'] }}</h3>
          <h4 class="pb-heading mb-1 text-(--b-heading)">{{ $item['name'] }}</h4>
          <p class="text-(--b-text)">{{ $item['role'] }}</p>
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
