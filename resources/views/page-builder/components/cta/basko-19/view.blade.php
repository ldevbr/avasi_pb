<div class="overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap -m-5">
      <div class="w-full md:w-7/12 p-5">
        <div class="p-12 bg-(--b-accent) h-full rounded-2xl">
          <div class="md:max-w-lg h-full">
            <div class="flex flex-col justify-between h-full">
              <div class="mb-12">
                <h2 class="font-heading text-6xl text-(--b-button-text) tracking-tighter">{{ $data['title'] }}</h2>
              </div>
              <div class="inline-block">
                @if ($elements['subtitle'] && filled($data['subtitle']))
                <p class="mb-8 text-xl text-(--b-button-text) tracking-tight">{{ $data['subtitle'] }}</p>
                @endif
                @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary inline-block px-8 py-4 font-semibold tracking-tight'])
              </div>
            </div>
          </div>
        </div>
      </div>
      @if ($elements['image'])
      <div class="w-full md:w-5/12 p-5">
        <div class="h-full mx-auto overflow-hidden rounded-2xl">
          @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'object-cover h-full transform hover:scale-105 transition duration-500', 'placeholderClass' => 'object-cover h-full transform hover:scale-105 transition duration-500 w-full'])
        </div>
      </div>
      @endif
    </div>
  </div>
</div>
