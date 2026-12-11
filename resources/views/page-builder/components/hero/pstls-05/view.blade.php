<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap">
      <div class="bg-(--b-accent)/10 px-6 md:px-14 py-14 xl:py-20 xl:px-24 mb-14 md:max-w-sm lg:max-w-lg xl:max-w-2xl">
        <h1 class="text-5xl lg:text-6xl font-heading mb-6 text-(--b-heading)">{{ $data['title'] }} <span class="text-(--b-accent)">{{ $data['title_highlight'] }}</span> {{ $data['title_end'] }}</h1>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="max-w-md leading-8 mb-6">{{ $data['subtitle'] }}</p>
        @endif@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary inline-block w-full md:w-auto text-center px-8 py-3 font-bold'])
      </div>
      <div class="realtive max-w-sm w-full ml-auto xl:ml-0 xl:pl-6">
        @if ($elements['image'])
        @include('page-builder.partials.image', ['image' => $data['image'], 'class' => '-mt-20 xl:mt-36 xl:-ml-28 w-full', 'placeholderClass' => '-mt-20 xl:mt-36 xl:-ml-28 w-full aspect-[4/3]'])
        @endif
        <span class="block"></span></div>
    </div>
  </div>
</div>
