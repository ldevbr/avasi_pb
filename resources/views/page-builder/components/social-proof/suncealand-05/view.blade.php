<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-wrap -mx-4">
      <div class="w-full lg:w-1/3 px-4 mb-16 lg:mb-0">
        <div>
          <h2 class="pb-title sm:max-w-xs mb-10 text-(--b-heading)">{{ $data['title'] }}</h2>
          @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary relative group w-full sm:w-40 overflow-hidden'])
        </div>
      </div>
      <div class="w-full lg:w-2/3 px-4">
        <div class="flex flex-wrap items-center justify-center -mx-4">
          @foreach ($data['logos'] as $item)
          <div class="w-full sm:w-1/4 px-4">
            <div class="relative py-8">
              @include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'block mx-auto h-10 w-32'])
            </div>
          </div>
          @endforeach
          </div>
      </div>
    </div>
  </div>
</div>
