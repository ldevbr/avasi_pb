<div class="background-animate overflow-hidden overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="flex flex-wrap items-center -m-6">
      <div class="w-full lg:w-1/2 p-6">
        <div class="lg:max-w-xl">
          @if ($elements['items'] && filled($data['items']))
          @foreach ($data['items'] as $item)
          <p class="mb-8 font-heading max-w-max px-5 py-2.5 uppercase font-semibold text-xs tracking-wider text-(--b-accent) bg-gradient-blue2 rounded-full">{{ $item['text'] }}</p>
          @endforeach
          @endif
          <h1 class="mb-6 font-heading text-7xl md:text-9xl xl:text-9xl text-(--b-heading) font-bold">{{ $data['title'] }}</h1>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <span class="group relative font-heading px-10 py-5 w-full lg:w-auto uppercase text-(--b-background) text-xs font-semibold tracking-px bg-(--b-heading) overflow-hidden rounded-md">
            <p class="relative z-10">{{ $data['subtitle'] }}</p>
          </span>
          @endif
        </div>
      </div>
      @if ($elements['image'])
      <div class="w-full lg:w-1/2 p-6">@include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'block mx-auto w-full', 'placeholderClass' => 'block mx-auto w-full aspect-[4/3]'])</div>
      @endif
    </div>
  </div>
</div>
