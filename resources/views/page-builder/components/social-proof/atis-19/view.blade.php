<div class="relative overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="max-w-md mx-auto text-center">
      <h2 class="pb-title mb-8 text-(--b-heading)">{{ $data['title'] }}</h2>
      @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn'])
    </div>
    @foreach ($data['logos'] as $item)
    <div class="hidden lg:block relative">
      <div class="h-24 w-24 absolute flex items-center justify-center bg-(--b-surface) rounded-full">
        @include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'w-16 h-10'])
      </div>
      <div class="h-24 w-24 absolute left-0 top-0 mt-20 flex items-center justify-center bg-(--b-surface) rounded-full">
        @include('page-builder.partials.image', ['image' => $item['logo_2'], 'role' => 'logo', 'frame' => 'w-12 h-10'])
      </div>
      <div class="h-40 w-40 absolute flex items-center justify-center bg-(--b-surface) rounded-full">
        @include('page-builder.partials.image', ['image' => $item['logo_3'], 'role' => 'logo', 'frame' => 'w-24 h-10'])
      </div>
      <div class="h-40 w-40 absolute flex items-center justify-center bg-(--b-surface) rounded-full">
        @include('page-builder.partials.image', ['image' => $item['logo_4'], 'role' => 'logo', 'frame' => 'w-24 h-10'])
      </div>
      <div class="h-32 w-32 absolute flex items-center justify-center bg-(--b-surface) rounded-full">
        @include('page-builder.partials.image', ['image' => $item['logo_5'], 'role' => 'logo', 'frame' => 'w-16 h-10'])
      </div>
      <div class="h-24 w-24 absolute right-0 flex items-center justify-center bg-(--b-surface) rounded-full">
        @include('page-builder.partials.image', ['image' => $item['logo_6'], 'role' => 'logo', 'frame' => 'w-16 h-10'])
      </div>
    </div>
    @endforeach
    </div>
</div>
