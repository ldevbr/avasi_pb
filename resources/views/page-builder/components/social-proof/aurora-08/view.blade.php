<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="pb-container relative w-full overflow-hidden">
      @foreach ($data['logos'] as $item)
      <div class="relative flex items-center mb-10 overflow-x-auto snap-x snap-mandatory [scrollbar-width:thin]">
        <div class="pb-card shrink-0 flex items-center justify-center w-48 h-14 mr-6 py-1 px-6 border border-(--b-text)/20 snap-start">
          @include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'h-10 w-32'])
        </div>
        <div class="pb-card shrink-0 flex items-center justify-center w-48 h-14 mr-6 py-1 px-6 border border-(--b-text)/20 snap-start">
          @include('page-builder.partials.image', ['image' => $item['logo_2'], 'role' => 'logo', 'frame' => 'h-10 w-32'])
        </div>
        <div class="pb-card shrink-0 flex items-center justify-center w-48 h-14 mr-6 py-1 px-6 border border-(--b-text)/20 snap-start">
          @include('page-builder.partials.image', ['image' => $item['logo_3'], 'role' => 'logo', 'frame' => 'h-10 w-32'])
        </div>
        <div class="pb-card shrink-0 flex items-center justify-center w-48 h-14 mr-6 py-1 px-6 border border-(--b-text)/20 snap-start">
          @include('page-builder.partials.image', ['image' => $item['logo_4'], 'role' => 'logo', 'frame' => 'h-10 w-32'])
        </div>
        <div class="pb-card shrink-0 flex items-center justify-center w-48 h-14 mr-6 py-1 px-6 border border-(--b-text)/20 snap-start">
          @include('page-builder.partials.image', ['image' => $item['logo_5'], 'role' => 'logo', 'frame' => 'h-10 w-32'])
        </div>
        <div class="pb-card shrink-0 flex items-center justify-center w-48 h-14 mr-6 py-1 px-6 border border-(--b-text)/20 snap-start">
          @include('page-builder.partials.image', ['image' => $item['logo_6'], 'role' => 'logo', 'frame' => 'h-10 w-32'])
        </div>
        <div class="pb-card shrink-0 flex items-center justify-center w-48 h-14 mr-6 py-1 px-6 border border-(--b-text)/20 snap-start">
          @include('page-builder.partials.image', ['image' => $item['logo_7'], 'role' => 'logo', 'frame' => 'h-10 w-32'])
        </div>
        <div class="pb-card shrink-0 flex items-center justify-center w-48 h-14 mr-6 py-1 px-6 border border-(--b-text)/20 snap-start">
          @include('page-builder.partials.image', ['image' => $item['logo_8'], 'role' => 'logo', 'frame' => 'h-10 w-32'])
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
