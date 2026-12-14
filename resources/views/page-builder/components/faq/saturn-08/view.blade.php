<div class="relative overflow-hidden overflow-x-clip">
  <div class="pb-container relative">
    <div class="pb-container">
      <div class="text-center mb-24">
        @if ($elements['badge'] && filled($data['badge']))
        <span class="pb-eyebrow inline-block py-1 px-3 mb-4 text-(--b-accent) bg-(--b-accent)/10 rounded-full">{{ $data['badge'] }}</span>
        @endif
        <h1 class="pb-title text-(--b-heading)">{{ $data['title'] }}</h1>
      </div>
      <div class="flex flex-wrap -mx-4 -mb-8">
        @foreach ($data['questions'] as $item)
        <div class="w-full sm:w-1/2 lg:w-1/3 px-4 mb-8">
          <div class="pb-card flex flex-col h-full max-w-xs mx-auto md:max-w-none px-6 py-9 md:pl-9 md:pr-12 bg-(--b-background) shadow-lg">
            <h4 class="pb-heading text-(--b-heading) mb-4">{{ $item['question'] }}</h4>
            <p class="text-(--b-text) mb-4">{{ $item['answer'] }}</p>
            @include('page-builder.partials.button', ['button' => $item['button'], 'class' => 'pb-link inline-block mt-auto'])
          </div>
        </div>
        @endforeach
        </div>
    </div>
  </div>
</div>
