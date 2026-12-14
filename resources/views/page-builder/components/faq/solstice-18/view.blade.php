<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-wrap -mx-4">
      <div class="w-full lg:w-1/3 p-4">
        <h1 class="pb-title text-(--b-heading) mb-6">{{ $data['title'] }}</h1>
        <p class="text-(--b-heading) text-xl font-bold font-heading max-w-xs">
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <span class="pb-lead">{{ $data['subtitle'] }}</span>
          @endif
          <span></span>
          @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-link'])
          <span></span>
          @if ($elements['note'] && filled($data['note']))
          <span>{{ $data['note'] }}</span>
          @endif
        </p>
      </div>
      <div class="w-full lg:w-2/3 p-4">
        @foreach ($data['questions'] as $item)
        <div class="pb-card bg-(--b-heading) mb-3 p-6 cursor-pointer text-(--b-background)">
          <div class="flex items-center justify-between gap-6">
            <h2 class="pb-heading text-(--b-background)">{{ $item['question'] }}</h2>
            <span class="transform transition duration-200 w-6 h-6">
              <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewbox="0 0 24 24" fill="none">
                <path d="M19.5 8.25L12 15.75L4.5 8.25" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
              </svg>
            </span>
          </div>
          <div class="duration-500">
            <p class="mt-2">{{ $item['answer'] }}</p>
          </div>
        </div>
        @endforeach
        </div>
    </div>
  </div>
</div>
