<div class="overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="mb-11 max-w-2xl mx-auto text-center">
      <h2 class="font-heading mb-4 text-6xl tracking-tighter text-(--b-heading)">{{ $data['title'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="text-xl tracking-tight">{{ $data['subtitle'] }}</p>
      @endif
    </div>
    <ul class="flex flex-wrap items-center justify-center -m-1.5 mb-20">
      <li class="p-1.5">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary inline-block px-6 py-2.5 font-medium tracking-tight'])</li>
      @if ($elements['secondary_button'])
      <li class="p-1.5">@include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'inline-block px-6 py-2.5 font-medium text-(--b-text) hover:text-(--b-background) focus:text-(--b-background) hover:bg-(--b-heading) focus:bg-(--b-heading) rounded-full tracking-tight focus:ring-4 focus:ring-(--b-text)/20 transition duration-200'])</li>
      @endif
      @if ($elements['link'])
      <li class="p-1.5">@include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'inline-block px-6 py-2.5 font-medium text-(--b-text) hover:text-(--b-background) focus:text-(--b-background) hover:bg-(--b-heading) focus:bg-(--b-heading) rounded-full tracking-tight focus:ring-4 focus:ring-(--b-text)/20 transition duration-200'])</li>
      @endif
    </ul>
    @foreach ($data['benefits'] as $item)
    <div class="flex flex-wrap items-center -m-8">
      <div class="w-full md:w-1/2 p-8">
        @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'mx-auto transform hover:-translate-y-2 transition duration-500 w-full', 'placeholderClass' => 'mx-auto transform hover:-translate-y-2 transition duration-500 w-full aspect-[4/3]'])
      </div>
      <div class="w-full md:flex-1 p-8">
        <div class="md:max-w-sm">
          <h3 class="mb-4 text-2xl font-semibold text-(--b-heading)">{{ $item['title'] }}</h3>
          <p class="mb-6 text-(--b-text) tracking-tight">{{ $item['text'] }}</p>
          @include('page-builder.partials.button', ['button' => $item['button'], 'class' => 'pb-btn inline-flex items-center px-5 py-4 font-semibold tracking-tight'])
        </div>
      </div>
    </div>
    @endforeach
    </div>
</div>
