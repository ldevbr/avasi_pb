<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="mb-16 text-center">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="text-sm text-(--b-heading) uppercase">{{ $data['badge'] }}</span>
      @endif
      <h2 class="mt-2 text-4xl lg:text-5xl text-(--b-heading) font-bold font-heading">{{ $data['title'] }}</h2>
    </div>
    <div class="flex flex-wrap -mx-4 -mb-12">
      @foreach ($data['questions'] as $item)
      <div class="w-full md:w-1/2 lg:w-1/3 px-4 mb-12">
        <div class="relative pt-12 px-6 pb-6 bg-(--b-heading) rounded-2xl text-(--b-background)">
          <span class="absolute top-0 left-0 ml-8 -mt-8 flex justify-center items-center w-16 h-16 rounded-full bg-(--b-surface)">
            <span class="flex items-center justify-center w-8 h-8 text-lg font-bold bg-(--b-heading) text-(--b-background) rounded-full">{{ $item['question'] }}</span>
          </span>
          <h3 class="mb-4 text-2xl font-bold font-heading text-(--b-heading)">{{ $item['extra_text'] }}</h3>
          <p class="text-lg leading-loose text-(--b-background)">{{ $item['answer'] }}</p>
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
