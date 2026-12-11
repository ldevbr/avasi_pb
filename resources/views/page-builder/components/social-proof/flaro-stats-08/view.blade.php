<div class="overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap max-w-7xl mx-auto -m-8">
      <div class="w-full md:w-1/2 p-8">
        <div class="md:max-w-md">
          <h2 class="mb-8 text-6xl md:text-8xl xl:text-9xl font-bold font-heading tracking-px-n leading-none text-(--b-heading)">{{ $data['title'] }}</h2>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="text-lg text-(--b-text) font-medium leading-normal">{{ $data['subtitle'] }}</p>
          @endif
        </div>
      </div>
      @if ($elements['image'])
      <div class="w-full md:w-1/2 p-8">
        <div class="relative mx-auto overflow-hidden transform hover:-translate-y-4 transition ease-in-out duration-1000">
          @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'object-cover w-full', 'placeholderClass' => 'object-cover w-full aspect-[4/3]'])
        </div>
      </div>
      @endif
    </div>
  </div>
</div>
