<div class="px-4 lg:px-10 overflow-x-clip">
  <nav class="relative flex justify-between items-center">
    @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
    <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-7">
    @else
    <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
    @endif
    <div class="lg:hidden">
    </div>
    <div class="hidden lg:block absolute top-1/2 left-1/2 transform -translate-y-1/2 -translate-x-1/2">
      <ul class="flex items-center text-(--b-heading) space-x-10">
        <li>@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'text-(--b-heading) font-bold text-lg'])</li>
        <span>
          <svg width="5" height="5" viewbox="0 0 5 5" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="2.5" cy="2.5" r="2.5" fill="currentColor"></circle></svg>
        </span>
        @if ($elements['secondary_button'])
        <li>@include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'text-(--b-heading) font-bold text-lg'])</li>
        @endif
        <span>
          <svg width="5" height="5" viewbox="0 0 5 5" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="2.5" cy="2.5" r="2.5" fill="currentColor"></circle></svg>
        </span>
        @if ($elements['link'])
        <li>@include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'text-(--b-heading) font-bold text-lg'])</li>
        @endif
        <span>
          <svg width="5" height="5" viewbox="0 0 5 5" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="2.5" cy="2.5" r="2.5" fill="currentColor"></circle></svg>
        </span>
        @if ($elements['link_2'])
        <li>@include('page-builder.partials.button', ['button' => $data['link_2'], 'class' => 'text-(--b-heading) font-bold text-lg'])</li>
        @endif
      </ul>
    </div>
    @if ($elements['link_3'])
    <div class="hidden lg:block">@include('page-builder.partials.button', ['button' => $data['link_3'], 'class' => 'pb-btn-secondary inline-block px-12 py-4 font-bold border'])</div>
    @endif
  </nav>
</div>
