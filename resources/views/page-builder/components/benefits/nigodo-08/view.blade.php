<div class="relative overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto relative">
    <div class="flex flex-wrap -mx-4 items-center">
      <div class="w-full lg:w-1/2 px-4 mb-12 lg:mb-0">
        @if ($elements['badge'] && filled($data['badge']))
        <span class="text-lg font-extrabold text-(--b-accent)">{{ $data['badge'] }}</span>
        @endif
        <h1 class="text-3xl sm:text-4xl lg:text-5xl 2xl:text-6xl font-extrabold font-heading mt-2 mb-10 text-(--b-heading)">{{ $data['title'] }}</h1>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="text-xl font-extrabold leading-8 mb-8">{{ $data['subtitle'] }}</p>
        @endif
        @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-block w-full md:w-auto py-4 px-6 text-center leading-6 text-lg font-extrabold border-3 shadow-sm'])
      </div>
      @if ($elements['image'])
      <div class="w-full lg:w-1/2 px-4">
        @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'block lg:max-w-lg w-full lg:ml-auto h-156 object-cover border-3 border-(--b-accent) rounded-2xl shadow-lg', 'placeholderClass' => 'block lg:max-w-lg w-full lg:ml-auto h-156 object-cover border-3 border-(--b-accent) rounded-2xl shadow-lg'])
      </div>
      @endif
    </div>
  </div>
</div>
