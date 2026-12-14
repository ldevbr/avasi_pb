<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="max-w-2xl text-center mx-auto mb-24">
      <h2 class="pb-title mb-4 text-(--b-heading)">{{ $data['title'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="pb-lead text-(--b-text)">{{ $data['subtitle'] }}</p>
      @endif
    </div>
    <div class="flex flex-wrap -m-8">
      @foreach ($data['questions'] as $item)
      <div class="w-full md:w-1/2 p-8">
        <h4 class="pb-heading mb-4 text-(--b-heading)">{{ $item['question'] }}</h4>
        <p class="text-(--b-text)">{{ $item['answer'] }}</p>
      </div>
      @endforeach
      </div>
  </div>
</div>
