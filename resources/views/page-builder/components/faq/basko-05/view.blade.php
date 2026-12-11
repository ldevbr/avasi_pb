<div class="overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="max-w-2xl text-center mx-auto">
      <h2 class="font-heading mb-16 text-6xl tracking-tighter text-(--b-heading)">{{ $data['title'] }}</h2>
    </div>
    <div class="max-w-4xl mx-auto">
      <div class="flex flex-wrap pb-12">
        @foreach ($data['questions'] as $item)
        <div class="w-full">
          <div class="cursor-pointer relative z-50 block p-8 bg-(--b-background) border border-(--b-text)/20 hover:border-(--b-text)/20 rounded-xl transition duration-200">
            <h3 class="text-xl font-semibold tracking-tight text-(--b-heading)">{{ $item['question'] }}</h3>
            <div class="overflow-hidden h-0 duration-500">
                <p class="mt-6 tracking-tight">{{ $item['answer'] }}</p>
            </div>
          </div>
        </div>
        @endforeach
        </div>
      <p class="text-(--b-text) text-center">
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <span>{{ $data['subtitle'] }}</span>
        @endif
        @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'text-(--b-accent) hover:text-(--b-accent)'])
      </p>
    </div>
  </div>
</div>
