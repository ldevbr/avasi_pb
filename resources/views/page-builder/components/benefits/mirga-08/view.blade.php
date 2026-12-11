<div class="overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="mb-16 md:mb-32 max-w-5xl mx-auto text-center">
      <h1 class="relative mb-16 text-6xl sm:text-9xl xl:text-9xl font-semibold font-heading text-(--b-heading)">{{ $data['title'] }}</h1>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="text-xl text-(--b-text) font-medium tracking-tight">{{ $data['subtitle'] }}</p>
      @endif
    </div>
    <div class="flex flex-wrap -m-3 mb-16">
      @foreach ($data['benefits'] as $item)
      <div class="w-full md:w-1/2 xl:w-1/3 p-3">
        <div class="px-10 py-14 h-full bg-(--b-background) rounded-4xl">
          <div class="flex flex-col justify-between h-full">
            <div class="w-full mb-8">
              <h4 class="mb-8 text-4xl font-semibold tracking-tight font-heading text-(--b-heading)">{{ $item['title'] }}</h4>
              <p class="mb-6 text-xl text-(--b-text) font-medium tracking-tight">{{ $item['text'] }}</p>
              <p class="text-xl text-(--b-text) font-medium tracking-tight">{{ $item['extra_text'] }}</p>
            </div>
            <div class="w-full">
              @include('page-builder.partials.button', ['button' => $item['button'], 'class' => 'pb-btn-secondary inline-flex justify-center items-center text-center h-16 mb-10 p-5 font-semibold tracking-tight text-xl border'])
              @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'mx-auto object-cover w-full', 'placeholderClass' => 'mx-auto object-cover w-full aspect-[4/3]'])
            </div>
          </div>
        </div>
      </div>
      @endforeach
      </div>
    <div class="flex flex-wrap justify-center">
      <div class="w-auto">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary inline-flex justify-center items-center text-center h-20 p-5 font-semibold tracking-tight text-2xl'])</div>
    </div>
  </div>
</div>
