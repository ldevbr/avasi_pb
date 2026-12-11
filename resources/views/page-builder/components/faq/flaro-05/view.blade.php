<div class="overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    @if ($elements['badge'] && filled($data['badge']))
    <p class="mb-5 text-sm text-(--b-accent) font-semibold uppercase tracking-px">{{ $data['badge'] }}</p>
    @endif
    <h2 class="mb-16 text-6xl md:text-8xl xl:text-9xl font-bold font-heading tracking-px-n leading-none text-(--b-heading)">{{ $data['title'] }}</h2>
    <div class="md:max-w-5xl">
      <div class="flex flex-wrap -m-4">
        @foreach ($data['questions'] as $item)
        <div class="w-full md:w-1/2 p-4">
          <div class="p-6 border border-(--b-text)/20 rounded-2xl shadow-2xl">
            <h3 class="mb-4 text-lg font-semibold leading-normal text-(--b-heading)">{{ $item['question'] }}</h3>
            <p class="font-sans text-(--b-text) leading-relaxed">{{ $item['answer'] }}</p>
          </div>
        </div>
        @endforeach
        </div>
    </div>
    @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary mt-8 font-sans block max-w-max font-semibold border-b'])
  </div>
</div>
