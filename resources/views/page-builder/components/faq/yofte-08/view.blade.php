<div class="overflow-x-hidden overflow-x-clip">
  <div class="pb-container">
    <h2 class="pb-title mb-12 text-(--b-heading)">{{ $data['title'] }}</h2>
      <div class="flex flex-wrap -mx-4">
      @foreach ($data['questions'] as $item)
      <div class="w-full lg:w-1/2 px-4 md:px-8 mb-12 lg:mb-0">
        <h2 class="pb-heading mb-16 text-(--b-heading)">{{ $item['question'] }}</h2>
        <div class="pt-12 pb-16 pr-8 md:pr-20 w-full bg-(--b-surface)">
          <div class="pl-8 md:pl-16 lg:pl-28 border-l-2 border-(--b-accent)">
            <h3 class="mb-5 text-(--b-heading)">{{ $item['extra_text'] }}</h3>
            <p class="text-(--b-text)">{{ $item['answer'] }}</p>
          </div>
        </div>
      </div>
      @endforeach
      </div>
    <div class="mt-20 text-center">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn'])</div>
  </div>
</div>
