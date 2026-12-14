<div class="overflow-x-clip">
  <div class="pb-container">
    @if ($elements['badge'] && filled($data['badge']))
    <span class="pb-eyebrow inline-block py-px px-2 mb-4 text-(--b-accent) bg-(--b-accent)/10 rounded-full">{{ $data['badge'] }}</span>
    @endif
    <h3 class="pb-title mb-4 text-(--b-heading)">{{ $data['title'] }}</h3>
    @if ($elements['subtitle'] && filled($data['subtitle']))
    <p class="pb-lead mb-12 text-(--b-text)">{{ $data['subtitle'] }}</p>
    @endif
    <div class="flex flex-wrap justify-center -mx-4">
      @foreach ($data['plans'] as $item)
      <div class="w-full md:w-1/2 lg:w-1/3 p-4">
        <div class="pb-card flex flex-col items-center pt-10 px-8 pb-8 bg-(--b-surface) shadow-md hover:scale-105 transition duration-500">
          <span class="pb-heading inline-block py-px px-2 mb-6 text-(--b-accent) bg-(--b-accent)/10 uppercase rounded-full">{{ $item['name'] }}</span>
          <h3 class="mb-4 text-(--b-accent)">{{ $item['text'] }}</h3>
          <div class="mb-4">
            <span class="relative -top-6 right-1 text-(--b-heading)">{{ $item['extra_text'] }}</span>
            <span class="text-5xl text-(--b-heading) font-medium">{{ $loop->iteration }}</span>
            <span class="text-(--b-heading)">{{ $item['period'] }}</span>
          </div>
          <p class="mb-7 text-(--b-text)">{{ $item['extra_text_2'] }}</p>
          <ul class="self-start mb-8">
            @foreach ($pb->lines($item['features']) as $line)
            <li class="flex items-center mb-3 text-(--b-text) font-medium">
              <span>{{ $line }}</span>
            </li>
            @endforeach
            </ul>
          @include('page-builder.partials.button', ['button' => $item['button'], 'class' => 'pb-btn w-full shadow-xs'])
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
