<div class="relative overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto relative">
    <div class="flex flex-wrap -mx-4 items-center">
      <div class="w-full lg:w-1/2 px-4 mb-20 lg:mb-0">
        <h1 class="max-w-lg xl:max-w-none text-3xl sm:text-4xl xl:text-5xl font-extrabold font-heading mb-6 text-(--b-heading)">{{ $data['title'] }}</h1>
        @if ($elements['items'] && filled($data['items']))
        <div class="mb-8">
          @foreach ($data['items'] as $item)
          <div class="flex mb-4 items-center">
            <span class="text-lg font-extrabold">{{ $item['text'] }}</span>
          </div>
          @endforeach
          </div>
        @endif
        <div class="flex flex-wrap items-center">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-block w-full md:w-auto py-4 px-6 mb-4 md:mb-0 md:mr-4 text-center leading-6 text-lg font-extrabold border-3 shadow-sm'])
          @if ($elements['secondary_button'])
          @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary inline-block w-full md:w-auto py-4 px-6 text-center leading-6 text-lg font-extrabold border-3 shadow-sm'])
          @endif
        </div>
      </div>
      @if ($elements['image'])
      <div class="w-full lg:w-1/2 px-4">
        @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'block mx-auto w-full h-156 object-cover border-3 border-(--b-accent) rounded-2xl shadow-lg', 'placeholderClass' => 'block mx-auto w-full h-156 object-cover border-3 border-(--b-accent) rounded-2xl shadow-lg'])
      </div>
      @endif
    </div>
  </div>
</div>
