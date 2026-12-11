<div class="overflow-x-hidden overflow-x-clip">
  <div class="container px-4 mx-auto relative">
    <div class="relative overflow-hidden">
      <div class="relative flex flex-wrap items-center">
        <div class="w-full md:w-4/6 p-10 lg:pl-40">
          @if ($elements['badge'] && filled($data['badge']))
          <span class="text-xl md:text-2xl text-(--b-heading)">{{ $data['badge'] }}</span>
          @endif
          <h2 class="mt-4 mb-14 text-4xl md:text-5xl font-bold font-heading text-(--b-heading)">{{ $data['title'] }}</h2>
          @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-block font-bold font-heading py-4 px-8 uppercase'])
        </div>
        @if ($elements['image'])
        @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'relative ml-auto w-full md:w-2/6 h-96 object-cover', 'placeholderClass' => 'relative ml-auto w-full md:w-2/6 h-96 object-cover'])
        @endif
      </div>
    </div>
  </div>
</div>
