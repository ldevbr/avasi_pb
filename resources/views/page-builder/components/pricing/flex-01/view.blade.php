<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    @if ($elements['badge'] && filled($data['badge']))
    <span class="inline-block py-px px-2 mb-4 text-xs leading-5 text-(--b-accent) bg-(--b-accent)/10 font-medium uppercase rounded-full">{{ $data['badge'] }}</span>
    @endif
    <h3 class="mb-4 text-3xl md:text-5xl text-(--b-heading) font-bold tracking-tighter">{{ $data['title'] }}</h3>
    @if ($elements['subtitle'] && filled($data['subtitle']))
    <p class="mb-12 text-lg md:text-xl text-(--b-text) font-medium">{{ $data['subtitle'] }}</p>
    @endif
    <div class="flex flex-wrap justify-center -mx-4">
      @foreach ($data['plans'] as $item)
      <div class="w-full md:w-1/2 lg:w-1/3 p-4">
        <div class="flex flex-col items-center pt-10 px-8 pb-8 bg-(--b-surface) rounded-md shadow-md hover:scale-105 transition duration-500">
          <span class="inline-block py-px px-2 mb-6 text-xs leading-5 text-(--b-accent) bg-(--b-accent)/10 font-medium uppercase rounded-full">{{ $item['name'] }}</span>
          <h3 class="mb-4 text-lg md:text-xl text-(--b-accent) font-medium">{{ $item['text'] }}</h3>
          <div class="mb-4">
            <span class="relative -top-6 right-1 text-2xl text-(--b-heading) font-medium">{{ $item['extra_text'] }}</span>
            <span class="text-5xl text-(--b-heading) font-medium">{{ $item['price'] }}</span>
            <span class="text-3xl text-(--b-heading) font-medium">{{ $item['period'] }}</span>
          </div>
          <p class="mb-7 text-lg md:text-xl text-(--b-text) font-medium">{{ $item['extra_text_2'] }}</p>
          <ul class="self-start mb-8">
            @foreach ($pb->lines($item['features']) as $line)
            <li class="flex items-center mb-3 text-(--b-text) font-medium">
              <span>{{ $line }}</span>
            </li>
            @endforeach
            </ul>
          @include('page-builder.partials.button', ['button' => $item['button'], 'class' => 'pb-btn inline-block py-3 px-7 w-full font-medium text-center shadow-xs'])
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
