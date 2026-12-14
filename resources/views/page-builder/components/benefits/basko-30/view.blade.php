<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="mb-11 max-w-2xl mx-auto text-center">
      <h2 class="pb-title mb-4 text-(--b-heading)">{{ $data['title'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="pb-lead">{{ $data['subtitle'] }}</p>
      @endif
    </div>
    <ul class="flex flex-wrap items-center justify-center -m-1.5 mb-20">
      <li class="p-1.5">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary'])</li>
      @if ($elements['secondary_button'])
      <li class="p-1.5">@include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-link inline-block px-6 py-2.5 focus:bg-(--b-heading) rounded-full focus:ring-4 focus:ring-(--b-text)/20 transition duration-200'])</li>
      @endif
      @if ($elements['link'])
      <li class="p-1.5">@include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'pb-link inline-block px-6 py-2.5 focus:bg-(--b-heading) rounded-full focus:ring-4 focus:ring-(--b-text)/20 transition duration-200'])</li>
      @endif
    </ul>
    @foreach ($data['benefits'] as $item)
    <div class="flex flex-wrap items-center -m-8">
      <div class="w-full md:w-1/2 p-8">
        @include('page-builder.partials.image', ['image' => $item['image'], 'role' => 'photo', 'frame' => 'mx-auto transform hover:-translate-y-2 transition duration-500 w-full aspect-[4/3] max-h-[40rem]'])
      </div>
      <div class="w-full md:flex-1 p-8">
        <div class="md:max-w-sm">
          <h3 class="pb-heading mb-4 text-(--b-heading)">{{ $item['title'] }}</h3>
          <p class="mb-6 text-(--b-text)">{{ $item['text'] }}</p>
          @include('page-builder.partials.button', ['button' => $item['button'], 'class' => 'pb-btn'])
        </div>
      </div>
    </div>
    @endforeach
    </div>
</div>
