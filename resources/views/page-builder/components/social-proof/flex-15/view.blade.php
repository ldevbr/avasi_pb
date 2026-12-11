<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap items-center -mx-4">
      <div class="w-full lg:w-1/2 px-4 mb-10">
        <div class="max-w-md">
          @if ($elements['badge'] && filled($data['badge']))
          <span class="inline-block py-px px-2 mb-4 text-xs leading-5 text-(--b-accent) bg-(--b-accent)/10 font-medium uppercase rounded-full">{{ $data['badge'] }}</span>
          @endif
          <h3 class="mb-8 text-4xl md:text-5xl text-(--b-heading) font-bold tracking-tighter">{{ $data['title'] }}</h3>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="text-lg md:text-xl text-(--b-text) font-medium">{{ $data['subtitle'] }}</p>
          @endif
        </div>
      </div>
      <div class="w-full lg:w-1/2 px-4">
        <div class="flex flex-wrap justify-center -mx-4">
          @foreach ($data['logos'] as $item)
          <div class="w-full md:w-1/2 px-4 mb-8">
            <div class="flex items-center h-32 md:h-36 px-4 md:px-8 rounded-md bg-(--b-surface) shadow-md">
              @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => 'mx-auto', 'placeholderClass' => 'mx-auto h-8 w-28'])
            </div>
          </div>
          @endforeach
          </div>
      </div>
    </div>
  </div>
</div>
