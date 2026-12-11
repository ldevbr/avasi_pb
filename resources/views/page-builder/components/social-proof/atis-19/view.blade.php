<div class="relative overflow-hidden overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="max-w-md mx-auto text-center">
      <h2 class="mb-8 text-4xl lg:text-5xl font-bold font-heading text-(--b-heading)">{{ $data['title'] }}</h2>
      @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-block py-2 px-6 font-bold leading-loose'])
    </div>
    @foreach ($data['logos'] as $item)
    <div class="hidden lg:block relative">
      <div class="h-24 w-24 absolute flex items-center justify-center bg-(--b-surface) rounded-full">
        @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => 'w-16', 'placeholderClass' => 'w-16 h-8 w-28'])
      </div>
      <div class="h-24 w-24 absolute left-0 top-0 mt-20 flex items-center justify-center bg-(--b-surface) rounded-full">
        @include('page-builder.partials.image', ['image' => $item['logo_2'], 'class' => 'w-12', 'placeholderClass' => 'w-12 h-8 w-28'])
      </div>
      <div class="h-40 w-40 absolute flex items-center justify-center bg-(--b-surface) rounded-full">
        @include('page-builder.partials.image', ['image' => $item['logo_3'], 'class' => 'w-24', 'placeholderClass' => 'w-24 h-8 w-28'])
      </div>
      <div class="h-40 w-40 absolute flex items-center justify-center bg-(--b-surface) rounded-full">
        @include('page-builder.partials.image', ['image' => $item['logo_4'], 'class' => 'w-24', 'placeholderClass' => 'w-24 h-8 w-28'])
      </div>
      <div class="h-32 w-32 absolute flex items-center justify-center bg-(--b-surface) rounded-full">
        @include('page-builder.partials.image', ['image' => $item['logo_5'], 'class' => 'w-16', 'placeholderClass' => 'w-16 h-8 w-28'])
      </div>
      <div class="h-24 w-24 absolute right-0 flex items-center justify-center bg-(--b-surface) rounded-full">
        @include('page-builder.partials.image', ['image' => $item['logo_6'], 'class' => 'w-16', 'placeholderClass' => 'w-16 h-8 w-28'])
      </div>
    </div>
    @endforeach
    </div>
</div>
