<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="relative max-w-6xl w-full mx-auto overflow-hidden">
      @foreach ($data['logos'] as $item)
      <div class="relative flex items-center mb-10">
        <div class="shrink-0 flex items-center justify-center w-48 h-14 mr-6 py-1 px-6 border border-(--b-text)/20 rounded-xl">
          @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => '', 'placeholderClass' => 'h-8 w-28'])
        </div>
        <div class="shrink-0 flex items-center justify-center w-48 h-14 mr-6 py-1 px-6 border border-(--b-text)/20 rounded-xl">
          @include('page-builder.partials.image', ['image' => $item['logo_2'], 'class' => '', 'placeholderClass' => 'h-8 w-28'])
        </div>
        <div class="shrink-0 flex items-center justify-center w-48 h-14 mr-6 py-1 px-6 border border-(--b-text)/20 rounded-xl">
          @include('page-builder.partials.image', ['image' => $item['logo_3'], 'class' => '', 'placeholderClass' => 'h-8 w-28'])
        </div>
        <div class="shrink-0 flex items-center justify-center w-48 h-14 mr-6 py-1 px-6 border border-(--b-text)/20 rounded-xl">
          @include('page-builder.partials.image', ['image' => $item['logo_4'], 'class' => '', 'placeholderClass' => 'h-8 w-28'])
        </div>
        <div class="shrink-0 flex items-center justify-center w-48 h-14 mr-6 py-1 px-6 border border-(--b-text)/20 rounded-xl">
          @include('page-builder.partials.image', ['image' => $item['logo_5'], 'class' => '', 'placeholderClass' => 'h-8 w-28'])
        </div>
        <div class="shrink-0 flex items-center justify-center w-48 h-14 mr-6 py-1 px-6 border border-(--b-text)/20 rounded-xl">
          @include('page-builder.partials.image', ['image' => $item['logo_6'], 'class' => '', 'placeholderClass' => 'h-8 w-28'])
        </div>
        <div class="shrink-0 flex items-center justify-center w-48 h-14 mr-6 py-1 px-6 border border-(--b-text)/20 rounded-xl">
          @include('page-builder.partials.image', ['image' => $item['logo_7'], 'class' => '', 'placeholderClass' => 'h-8 w-28'])
        </div>
        <div class="shrink-0 flex items-center justify-center w-48 h-14 mr-6 py-1 px-6 border border-(--b-text)/20 rounded-xl">
          @include('page-builder.partials.image', ['image' => $item['logo_8'], 'class' => '', 'placeholderClass' => 'h-8 w-28'])
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
