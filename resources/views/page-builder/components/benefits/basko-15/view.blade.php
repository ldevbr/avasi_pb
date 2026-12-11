<div class="overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap lg:items-center -m-8">
      <div class="w-full md:w-1/2 p-8">
        <div class="md:max-w-md">
          <div class="flex flex-wrap -m-10">
            <div class="w-auto p-10">
              <h3 class="mb-4 text-2xl text-(--b-heading) font-semibold">{{ $data['title'] }}</h3>
              @if ($elements['subtitle'] && filled($data['subtitle']))
              <p class="text-xl text-(--b-text) tracking-tight">{{ $data['subtitle'] }}</p>
              @endif
            </div>
            <div class="w-auto p-10">
              @if ($elements['extra_text'] && filled($data['extra_text']))
              <h3 class="mb-4 text-2xl text-(--b-heading) font-semibold">{{ $data['extra_text'] }}</h3>
              @endif
              @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
              <p class="text-xl text-(--b-text) tracking-tight">{{ $data['extra_text_2'] }}</p>
              @endif
            </div>
            <div class="w-auto p-10">
              @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
              <h3 class="mb-4 text-2xl text-(--b-heading) font-semibold">{{ $data['extra_text_3'] }}</h3>
              @endif
              @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
              <p class="text-xl text-(--b-text) tracking-tight">{{ $data['extra_text_4'] }}</p>
              @endif
            </div>
          </div>
        </div>
      </div>
      @if ($elements['image'])
      <div class="w-full md:w-1/2 p-8">
        <div class="mx-auto">
          @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'transform hover:-translate-y-2 transition duration-500 w-full', 'placeholderClass' => 'transform hover:-translate-y-2 transition duration-500 w-full aspect-[4/3]'])
        </div>
      </div>
      @endif
    </div>
  </div>
</div>
