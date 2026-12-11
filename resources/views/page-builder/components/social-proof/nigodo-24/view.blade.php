<div class="relative overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto relative">
    <div class="flex flex-wrap -mx-4 items-center">
      <div class="w-full lg:w-1/2 px-4 mb-14 lg:mb-0">
        @if ($elements['badge'] && filled($data['badge']))
        <span class="text-lg font-extrabold text-(--b-accent)">{{ $data['badge'] }}</span>
        @endif
        <h1 class="text-3xl sm:text-4xl xl:text-5xl font-extrabold font-heading mt-2 mb-10 text-(--b-heading)">{{ $data['title'] }}</h1>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="text-xl font-extrabold leading-8">{{ $data['subtitle'] }}</p>
        @endif
      </div>
      <div class="w-full lg:w-1/2 px-4">
        <div class="flex flex-wrap -mx-4">
          @foreach ($data['logos'] as $item)
          <div class="w-full md:w-1/2 px-4 mb-8">
            <div class="flex items-center justify-center h-44 p-6 md:px-12 bg-(--b-background) border-3 border-(--b-accent) rounded-2xl shadow-md">
              @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => '', 'placeholderClass' => 'h-8 w-28'])
            </div>
          </div>
          @endforeach
          </div>
      </div>
    </div>
  </div>
</div>
