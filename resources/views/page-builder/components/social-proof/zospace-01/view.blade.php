<div class="overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap items-center -mx-4">
      <div class="w-full lg:w-2/5 px-4 mb-20 lg:mb-0">
        <div class="lg:max-w-lg">
          @if ($elements['badge'] && filled($data['badge']))
          <span class="text-lg text-(--b-accent) font-bold">{{ $data['badge'] }}</span>
          @endif
          <h2 class="mt-8 mb-12 text-6xl 2xl:text-7xl font-bold font-heading text-(--b-heading)">{{ $data['title'] }}</h2>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="text-lg text-(--b-heading)">{{ $data['subtitle'] }}</p>
          @endif
        </div>
      </div>
      <div class="w-full lg:w-3/5 px-4">
        <div class="flex justify-center items-center">
          @if ($elements['image'])
          <div class="py-8 px-2 sm:px-6 mr-3 bg-(--b-surface) rounded-lg">
            @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'h-16 mx-auto', 'placeholderClass' => 'h-16 mx-auto w-full'])
          </div>
          @endif
          @foreach ($data['logos'] as $item)
          <div class="flex flex-col mr-3">
            <div class="inline-block ml-auto py-12 px-4 sm:px-8 mb-3 bg-(--b-surface) rounded-lg">
              @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => 'h-6 mx-auto', 'placeholderClass' => 'h-6 mx-auto h-8 w-28'])
            </div>
            <div class="py-16 px-2 sm:px-12 bg-(--b-surface) rounded-lg">
              @include('page-builder.partials.image', ['image' => $item['logo_2'], 'class' => 'h-4 md:h-8 mx-auto', 'placeholderClass' => 'h-4 md:h-8 mx-auto h-8 w-28'])
            </div>
          </div>
          @endforeach
          </div>
      </div>
    </div>
  </div>
</div>
