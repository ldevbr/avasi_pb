<div class="overflow-hidden relative overflow-x-clip">
  @if ($elements['subtitle'] && filled($data['subtitle']))
  <p class="text-center text-lg font-medium text-(--b-heading) mb-10">{{ $data['subtitle'] }}</p>
  @endif
  @foreach ($data['logos'] as $item)
  <div class="h-28 mb-4 transform -translate-x-24">
    <div class="absolute left-1/2 transform -translate-x-1/2 flex gap-4">
      <div class="w-80 h-28 bg-(--b-heading)/10 py-8 px-10 flex items-center justify-center rounded-2xl">
        @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => '', 'placeholderClass' => 'h-8 w-28'])
      </div>
      <div class="w-80 h-28 bg-(--b-heading)/10 py-8 px-10 flex items-center justify-center rounded-2xl">
        @include('page-builder.partials.image', ['image' => $item['logo_2'], 'class' => '', 'placeholderClass' => 'h-8 w-28'])
      </div>
      <div class="w-80 h-28 bg-(--b-heading)/10 py-8 px-10 flex items-center justify-center rounded-2xl">
        @include('page-builder.partials.image', ['image' => $item['logo_3'], 'class' => '', 'placeholderClass' => 'h-8 w-28'])
      </div>
      <div class="w-80 h-28 bg-(--b-heading)/10 py-8 px-10 flex items-center justify-center rounded-2xl">
        @include('page-builder.partials.image', ['image' => $item['logo_4'], 'class' => '', 'placeholderClass' => 'h-8 w-28'])
      </div>
      <div class="w-80 h-28 bg-(--b-heading)/10 py-8 px-10 flex items-center justify-center rounded-2xl">
        @include('page-builder.partials.image', ['image' => $item['logo_5'], 'class' => '', 'placeholderClass' => 'h-8 w-28'])
      </div>
    </div>
  </div>
  @endforeach
  </div>
