<div class="overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="text-center">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="inline-block py-px px-2 mb-4 text-xs leading-5 text-(--b-accent) bg-(--b-accent)/10 font-medium uppercase rounded-full">{{ $data['badge'] }}</span>
      @endif
      <h3 class="mb-4 text-3xl md:text-5xl text-(--b-heading) font-bold tracking-tighter">{{ $data['title'] }}</h3>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="mb-6 text-lg md:text-xl text-(--b-text) font-medium">{{ $data['subtitle'] }}</p>
      @endif
      <div class="flex mb-12 mx-auto max-w-max border border-(--b-text)/20 overflow-hidden rounded-md shadow-lg">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary py-3 px-5 text-sm font-medium border-r'])
        @if ($elements['secondary_button'])
        @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary py-3 px-5 text-sm font-medium'])
        @endif
      </div>
    </div>
    <div class="flex flex-wrap justify-center -mx-4">
      @foreach ($data['plans'] as $item)
      <div class="w-full md:w-1/2 p-4">
        <div class="flex flex-col pt-8 pb-8 bg-(--b-surface) rounded-md shadow-md hover:scale-105 transition duration-500">
          <div class="flex items-center justify-between px-8">
            <div>
              <h3 class="text-2xl md:text-3xl text-(--b-heading) font-semibold tracking-tighter">{{ $item['name'] }}</h3>
              <p class="text-(--b-text) font-medium">{{ $item['text'] }}</p>
            </div>
            <div>
              <span class="relative -top-10 right-1 text-3xl text-(--b-heading) font-bold">{{ $item['extra_text'] }}</span>
              <span class="text-6xl md:text-7xl text-(--b-heading) font-semibold tracking-tighter">{{ $item['price'] }}</span>
              <span class="inline-block ml-1 text-(--b-text) font-semibold">{{ $item['period'] }}</span>
            </div>
          </div>
          <div class="border-b border-(--b-text)/20"></div>
          <ul class="self-start px-8 pt-8 pb-16">
            @foreach ($pb->lines($item['features']) as $line)
            <li class="flex items-center mb-4 text-(--b-text) font-medium">
              <span>{{ $line }}</span>
            </li>
            @endforeach
            </ul>
          <div class="border-b border-(--b-text)/20"></div>
          <div class="px-8 pt-8">@include('page-builder.partials.button', ['button' => $item['button'], 'class' => 'pb-btn inline-block py-4 px-7 w-full text-base md:text-lg leading-6 font-medium text-center shadow-xs'])</div>
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
