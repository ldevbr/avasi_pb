<div class="relative overflow-hidden overflow-x-clip">
  <div class="bg-(--b-heading) h-16 mb-56 text-(--b-background)">
  </div>
  <div class="pb-container">
    <div class="max-w-4xl mx-auto text-center mb-32">
      <h2 class="pb-title text-(--b-heading)">{{ $data['title'] }}</h2>
    </div>
    @if ($elements['items'] && filled($data['items']))
    <div class="flex flex-wrap -mx-4 mb-32">
      @foreach ($data['items'] as $item)
      <div class="w-full lg:w-1/2 px-4 border-b lg:border-b-0 lg:border-r border-(--b-text)/20">
        <div class="sm:flex max-w-xs mx-auto py-10 items-start">
          <div>
            <span class="pb-heading text-(--b-text)">{{ $item['title'] }}</span>
            <h4 class="text-(--b-heading) mt-2 mb-7">{{ $item['text'] }}</h4>
            <span class="text-sm text-(--b-text)">{{ $item['extra_text'] }}</span>
          </div>
        </div>
      </div>
      @endforeach
      </div>
    @endif
    <div class="text-center">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn w-full sm:w-auto'])</div>
  </div>
</div>
