<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    @if ($elements['badge'] && filled($data['badge']))
    <p class="pb-eyebrow mb-5 text-(--b-accent)">{{ $data['badge'] }}</p>
    @endif
    <h2 class="pb-title mb-16 text-(--b-heading)">{{ $data['title'] }}</h2>
    <div class="md:max-w-5xl">
      <div class="flex flex-wrap -m-4">
        @foreach ($data['questions'] as $item)
        <div class="w-full md:w-1/2 p-4">
          <div class="pb-card p-6 border border-(--b-text)/20 shadow-2xl">
            <h3 class="pb-heading mb-4 text-(--b-heading)">{{ $item['question'] }}</h3>
            <p class="text-(--b-text)">{{ $item['answer'] }}</p>
          </div>
        </div>
        @endforeach
        </div>
    </div>
    @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary mt-8 max-w-max'])
  </div>
</div>
