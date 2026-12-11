<div class="relative overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap items-center -m-8">
      <div class="w-full md:w-1/2 p-8">
        <h2 class="mb-6 text-6xl md:text-7xl font-bold font-heading tracking-px-n leading-tight text-(--b-heading)">{{ $data['title'] }}</h2>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="font-sans text-lg text-(--b-heading) leading-relaxed md:max-w-lg">{{ $data['subtitle'] }}</p>
        @endif
      </div>
      @if ($elements['image'])
      <div class="w-full md:w-1/2 p-8">
        @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'transform hover:-translate-y-16 transition ease-in-out duration-1000 w-full', 'placeholderClass' => 'transform hover:-translate-y-16 transition ease-in-out duration-1000 w-full aspect-[4/3]'])
      </div>
      @endif
    </div>
  </div>
</div>
