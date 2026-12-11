<div class="overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap items-center -m-8">
      @if ($elements['image'])
      <div class="w-full md:w-1/2 p-8">
        <div class="mx-auto">
          @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'transform hover:-translate-y-2 transition duration-500 w-full', 'placeholderClass' => 'transform hover:-translate-y-2 transition duration-500 w-full aspect-[4/3]'])
        </div>
      </div>
      @endif
      <div class="w-full md:w-1/2 p-8">
        <div class="md:max-w-md">
          <div class="flex flex-wrap -m-6">
            <div class="w-auto p-6">
              <h3 class="mb-4 text-3xl font-semibold tracking-tighter text-(--b-heading)">{{ $data['title'] }}</h3>
              @if ($elements['subtitle'] && filled($data['subtitle']))
              <p class="tracking-tight">{{ $data['subtitle'] }}</p>
              @endif
            </div>
            <div class="w-auto p-6">
              @if ($elements['extra_text'] && filled($data['extra_text']))
              <h3 class="mb-4 text-3xl font-semibold tracking-tighter text-(--b-heading)">{{ $data['extra_text'] }}</h3>
              @endif
              @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
              <p class="tracking-tight">{{ $data['extra_text_2'] }}</p>
              @endif
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
