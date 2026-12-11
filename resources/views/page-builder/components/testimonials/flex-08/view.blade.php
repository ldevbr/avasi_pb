<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="mb-16">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="inline-block py-px px-2 mb-4 text-xs leading-5 text-(--b-accent) bg-(--b-accent)/10 font-medium uppercase rounded-full">{{ $data['badge'] }}</span>
      @endif
      <h2 class="mb-4 text-4xl md:text-5xl leading-tight font-semibold tracking-tighter text-(--b-heading)">{{ $data['title'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="text-xl font-medium text-(--b-text)">{{ $data['subtitle'] }}</p>
      @endif
    </div>
    <div class="flex flex-wrap -mx-4">
      @foreach ($data['testimonials'] as $item)
      <div class="w-full md:w-1/2 lg:w-1/3 px-4 mb-8">
        <div class="flex flex-col h-full p-8 bg-(--b-surface) shadow-md rounded-md">
          <h3 class="pb-14 mb-auto text-xl md:text-2xl font-medium text-(--b-heading)">{{ $item['quote'] }}</h3>
          <h4 class="mb-1 text-lg font-semibold text-(--b-heading)">{{ $item['name'] }}</h4>
          <p class="text-lg text-(--b-text)">{{ $item['role'] }}</p>
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
