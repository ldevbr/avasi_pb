<div class="overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <h2 class="mb-7 text-6xl md:text-8xl xl:text-9xl font-bold font-heading text-center tracking-px-n leading-none text-(--b-heading)">{{ $data['title'] }}</h2>
    @if ($elements['subtitle'] && filled($data['subtitle']))
    <p class="mb-14 text-lg text-(--b-text) font-medium text-center mx-auto md:max-w-2xl">{{ $data['subtitle'] }}</p>
    @endif
    <div class="flex justify-center">
      <div class="inline-block">
        @if ($elements['image'])
        @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'mb-11 mx-auto transform hover:translate-y-3 transition ease-in-out duration-1000 w-full', 'placeholderClass' => 'mb-11 mx-auto transform hover:translate-y-3 transition ease-in-out duration-1000 w-full aspect-[4/3]'])
        @endif
        <ul class="flex flex-wrap justify-center -m-8">
          <li class="w-auto p-8">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'text-sm text-(--b-accent) hover:text-(--b-accent) font-semibold uppercase tracking-px'])</li>
          @if ($elements['secondary_button'])
          <li class="w-auto p-8">@include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'text-sm text-(--b-text) hover:text-(--b-text) font-semibold uppercase tracking-px'])</li>
          @endif
          @if ($elements['link'])
          <li class="w-auto p-8">@include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'text-sm text-(--b-text) hover:text-(--b-text) font-semibold uppercase tracking-px'])</li>
          @endif
          @if ($elements['link_2'])
          <li class="w-auto p-8">@include('page-builder.partials.button', ['button' => $data['link_2'], 'class' => 'text-sm text-(--b-text) hover:text-(--b-text) font-semibold uppercase tracking-px'])</li>
          @endif
        </ul>
      </div>
    </div>
  </div>
</div>
