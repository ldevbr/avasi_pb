<div class="relative overflow-hidden overflow-x-clip">
  <div class="relative container px-4 mx-auto">
    <div class="max-w-7xl mx-auto">
      <div class="flex flex-wrap items-center -mx-4 mb-24">
        <div class="w-full lg:w-2/3 px-4 mb-16 lg:mb-0">
          <div class="max-w-lg lg:max-w-2xl mx-auto lg:mx-0">
            <h1 class="font-heading text-5xl sm:text-6xl md:text-7xl font-bold text-(--b-heading) mb-8">{{ $data['title'] }}</h1>
            @if ($elements['subtitle'] && filled($data['subtitle']))
            <p class="max-w-xl text-2xl md:text-3xl font-semibold text-(--b-text)">{{ $data['subtitle'] }}</p>
            @endif
          </div>
        </div>
        @if ($elements['image'])
        <div class="w-full lg:w-1/3 px-4">
          @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'w-full max-w-lg mx-auto lg:mr-0', 'placeholderClass' => 'w-full max-w-lg mx-auto lg:mr-0 aspect-[4/3]'])
        </div>
        @endif
      </div>
      <div class="flex flex-wrap -mx-4">
        @foreach ($data['benefits'] as $item)
        <div class="w-full lg:w-1/3 px-4 mb-12 lg:mb-0 lg:border-r border-(--b-text)/20">
          <div class="max-w-xs mx-auto pb-10 lg:pb-5 text-center border-b border-(--b-text)/20 lg:border-b-0">
            <div class="flex mx-auto mb-5 items-center justify-center w-15 h-15 rounded-full bg-(--b-accent)/10">
              @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'w-full', 'placeholderClass' => 'w-full aspect-[4/3]'])
            </div>
            <h4 class="text-2xl text-(--b-heading) font-semibold">{{ $item['title'] }}</h4>
            <p class="text-(--b-text)">{{ $item['text'] }}</p>
          </div>
        </div>
        @endforeach
        </div>
    </div>
  </div>
</div>
