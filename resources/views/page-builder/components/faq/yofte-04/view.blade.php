<div class="overflow-x-hidden overflow-x-clip">
  <div class="pb-container">
    <h2 class="pb-title mb-16 text-(--b-heading)">{{ $data['title'] }}</h2>
    <div class="mb-20 flex -m-8 overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
      @foreach ($data['questions'] as $item)
      <div class="shrink-0 w-full max-w-xl p-8 snap-start">
        <div class="pt-12 pb-16 pr-8 md:pr-20 h-full bg-(--b-background)">
          <div class="pl-8 md:pl-16 lg:pl-28 border-l-2 border-(--b-accent)">
            <h3 class="pb-heading mb-5 text-(--b-heading)">{{ $item['question'] }}</h3>
            <p class="text-(--b-text)">{{ $item['answer'] }}</p>
          </div>
        </div>
      </div>
      @endforeach
      </div>
    <div class="flex items-center justify-between">
      <div class="relative mr-4 bg-(--b-surface) h-1 w-1/2 md:w-4/5">
      </div>
      <div class="ml-auto w-1/4 flex items-center overflow-x-auto snap-x snap-mandatory [scrollbar-width:thin]">
        <span class="pb-card mr-5 shrink-0 flex items-center justify-center w-12 h-12 bg-(--b-accent)/30 hover:bg-(--b-accent) snap-start">
          <svg width="8" height="12" viewbox="0 0 8 12" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M3.02344 5.99748L7.14844 10.1225L5.97043 11.3008L0.66742 5.99748L5.97043 0.694179L7.14844 1.87248L3.02344 5.99748Z" fill="white"></path>
          </svg>
        </span>
        <span class="pb-card shrink-0 flex items-center justify-center w-12 h-12 bg-(--b-accent)/30 hover:bg-(--b-accent) snap-start">
          <svg width="8" height="12" viewbox="0 0 8 12" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M4.97656 6.00252L0.851562 1.87752L2.02957 0.699219L7.33258 6.00252L2.02957 11.3058L0.851562 10.1275L4.97656 6.00252Z" fill="white"></path>
          </svg>
        </span>
      </div>
    </div>
  </div>
</div>
