<div class="overflow-x-clip">
  <div class="pb-container">
    <h2 class="pb-title mb-12 text-(--b-heading)">{{ $data['title'] }}</h2>
        <div class="pb-container text-center">
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <span class="pb-lead inline-flex items-center h-6 mb-16 px-2 uppercase text-(--b-button-text) bg-(--b-accent) rounded-full">{{ $data['subtitle'] }}</span>
        @endif
        @if ($elements['items'] && filled($data['items']))
        @foreach ($data['items'] as $item)
        <div>
            <h1 class="pb-heading text-(--b-heading) mb-16">
              <span class="pb-heading">{{ $item['title'] }}</span>
              <span class="pb-card inline-block ml-2 pb-px px-2 bg-(--b-accent) text-(--b-button-text)">{{ $item['text'] }}</span>
              <span>{{ $item['extra_text'] }}</span>
            </h1>
            <div class="mb-16">
              <span class="block text-(--b-heading)">{{ $item['extra_text_2'] }}</span>
              <span class="text-(--b-heading)">{{ $item['extra_text_3'] }}</span>
            </div>
        </div>
        @endforeach
        @endif
        <div class="flex justify-center items-center">
      </div>
    </div>
  </div>
</div>
