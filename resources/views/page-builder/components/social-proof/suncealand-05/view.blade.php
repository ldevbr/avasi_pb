<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap -mx-4">
      <div class="w-full lg:w-1/3 px-4 mb-16 lg:mb-0">
        <div>
          <h4 class="sm:max-w-xs text-4xl font-heading font-semibold leading-snug mb-10 text-(--b-heading)">{{ $data['title'] }}</h4>
          @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary relative group inline-flex h-15 w-full sm:w-40 items-center justify-center font-semibold overflow-hidden'])
        </div>
      </div>
      <div class="w-full lg:w-2/3 px-4">
        <div class="flex flex-wrap items-center justify-center -mx-4">
          @foreach ($data['logos'] as $item)
          <div class="w-full sm:w-1/4 px-4">
            <div class="relative py-8">
              @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => 'block mx-auto', 'placeholderClass' => 'block mx-auto h-8 w-28'])
            </div>
          </div>
          @endforeach
          </div>
      </div>
    </div>
  </div>
</div>
