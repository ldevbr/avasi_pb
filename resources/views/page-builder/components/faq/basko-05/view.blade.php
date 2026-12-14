<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="max-w-2xl text-center mx-auto">
      <h2 class="pb-title mb-16 text-(--b-heading)">{{ $data['title'] }}</h2>
    </div>
    <div class="max-w-4xl mx-auto">
      <div class="flex flex-wrap pb-12">
        @foreach ($data['questions'] as $item)
        <div class="w-full">
          <div class="pb-card cursor-pointer relative z-50 block p-8 bg-(--b-background) border border-(--b-text)/20 hover:border-(--b-text)/20 transition duration-200">
            <h3 class="pb-heading text-(--b-heading)">{{ $item['question'] }}</h3>
            <div class="duration-500">
                <p class="mt-6">{{ $item['answer'] }}</p>
            </div>
          </div>
        </div>
        @endforeach
        </div>
      <p class="text-(--b-text) text-center">
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <span class="pb-lead">{{ $data['subtitle'] }}</span>
        @endif
        @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-link'])
      </p>
    </div>
  </div>
</div>
