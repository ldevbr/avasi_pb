<div class="overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="max-w-2xl text-center mx-auto mb-24">
      <h2 class="font-heading mb-4 text-6xl tracking-tighter text-(--b-heading)">{{ $data['title'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="text-xl text-(--b-text) tracking-tight">{{ $data['subtitle'] }}</p>
      @endif
    </div>
    <div class="flex flex-wrap -m-8">
      @foreach ($data['questions'] as $item)
      <div class="w-full md:w-1/2 p-8">
        <h4 class="mb-4 font-semibold tracking-tight text-(--b-heading)">{{ $item['question'] }}</h4>
        <p class="text-(--b-text) tracking-tight">{{ $item['answer'] }}</p>
      </div>
      @endforeach
      </div>
  </div>
</div>
