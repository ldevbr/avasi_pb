<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="max-w-md mx-auto mb-20">
      <h2 class="pb-title mb-4 text-center text-(--b-heading)">{{ $data['title'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="pb-lead text-(--b-text) text-center">{{ $data['subtitle'] }}</p>
      @endif
    </div>
    <div class="flex flex-wrap -m-6 mb-24">
      @foreach ($data['questions'] as $item)
      <div class="w-full md:w-1/2 p-6">
        <div class="md:max-w-xl">
          <h2 class="pb-heading mb-4 text-(--b-heading)">{{ $item['question'] }}</h2>
          <p class="text-(--b-heading)">{{ $item['answer'] }}</p>
        </div>
      </div>
      @endforeach
      </div><div class="group block max-w-max mx-auto font-heading font-medium text-(--b-heading) hover:text-(--b-heading) text-base overflow-hidden">
      @if ($elements['extra_text'] && filled($data['extra_text']))
      <p class="mb-1">{{ $data['extra_text'] }}</p>
      @endif
      <div class="w-full transform -translate-x-0 group-hover:translate-x-full h-px transition ease-in-out duration-500"></div></div>
  </div>
</div>
