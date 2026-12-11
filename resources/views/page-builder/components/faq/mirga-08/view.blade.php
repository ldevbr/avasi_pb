<div class="overflow-x-clip">
  <div class="container mx-auto px-4">
    @if ($elements['badge'] && filled($data['badge']))
    <h3 class="text-5xl sm:text-7xl md:text-9xl font-semibold mb-10 font-heading text-(--b-heading)">{{ $data['badge'] }}</h3>
    @endif
    @if ($elements['extra_text'] && filled($data['extra_text']))
    <p class="text-(--b-text) text-2xl font-semibold tracking-tight mb-16">{{ $data['extra_text'] }}</p>
    @endif
    <div class="pt-6 pb-20 border-t border-(--b-text)/20">
      <div class="flex flex-wrap -mx-4">
        <div class="w-full lg:w-5/12 p-4">
          <h2 class="text-4xl font-semibold mb-6 tracking-tight font-heading text-(--b-heading)">{{ $data['title'] }}</h2>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="text-(--b-text) text-lg font-medium max-w-xs tracking-tight">{{ $data['subtitle'] }}</p>
          @endif
        </div>
        <div class="w-full lg:w-7/12 p-4">
          <div class="flex flex-wrap -mx-4">
            @foreach ($data['questions'] as $item)
            <div class="w-full md:w-1/2 p-4">
              <div class="mb-6">
                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewbox="0 0 32 32" fill="none">
                  <g clip-path="url(#clip0_231_2726)">
                    <path d="M16 0C7.17733 0 0 7.17733 0 16C0 24.8227 7.17733 32 16 32C24.8227 32 32 24.8227 32 16C32 7.17733 24.8227 0 16 0ZM26.5053 12.1613C25.7547 12.912 24.7373 13.3333 23.6773 13.3333H20.668L21.992 14.6573C22.4253 15.0907 22.668 15.6773 22.668 16.2893V18.0267C22.668 18.4453 22.5547 18.856 22.3387 19.2147L19.012 24.76C18.7987 25.116 18.4147 25.3333 18 25.3333H16.924C16.3827 25.3333 15.9107 24.9653 15.7787 24.4387L14.8547 20.74C14.7453 20.304 14.3547 19.9987 13.9053 19.9987H12.0027C10.5293 19.9987 9.336 18.8053 9.336 17.332V15.9387C9.336 15.1427 9.73333 14.4 10.396 13.9587L12.7373 12.3987C13.128 12.1387 13.588 11.9987 14.0573 11.9987H17.568C18.1773 11.9987 18.6707 11.5053 18.6707 10.896V9.788C18.6707 9.496 18.5547 9.21467 18.348 9.008L17.28 7.94C16.9227 7.58267 16.3667 7.51333 15.9333 7.77467L13.872 9.012C13.5227 9.22133 13.124 9.332 12.716 9.332H11.748C11.1533 9.332 10.6707 8.84933 10.6707 8.25467V7.15333C10.6707 6.84267 10.536 6.548 10.3027 6.34267L8.64267 4.89067C10.7533 3.48667 13.284 2.664 16.0027 2.664C21.4013 2.664 26.0507 5.896 28.1453 10.5213L26.5067 12.16L26.5053 12.1613Z" fill="currentColor"></path>
                  </g>
                  <defs><clippath><rect width="32" height="32" fill="white"></rect></clippath></defs>
                </svg>
              </div>
              <h2 class="text-4xl font-semibold mb-4 max-w-xs tracking-tight font-heading text-(--b-heading)">{{ $item['question'] }}</h2>
              <p class="text-(--b-text) text-lg font-medium max-w-xs tracking-tight">{{ $item['answer'] }}</p>
            </div>
            @endforeach
            </div>
        </div>
      </div>
    </div>
    <div class="pt-6 border-t border-(--b-text)/20">
      <div class="flex flex-wrap -mx-4">
        <div class="w-full lg:w-5/12 p-4">
          @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
          <h2 class="text-4xl font-semibold mb-6 tracking-tight font-heading text-(--b-heading)">{{ $data['extra_text_2'] }}</h2>
          @endif
          @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
          <p class="text-(--b-text) text-lg font-medium max-w-xs tracking-tight">{{ $data['extra_text_3'] }}</p>
          @endif
        </div>
        @if ($elements['items'] && filled($data['items']))
        <div class="w-full lg:w-7/12 p-4">
          <div class="flex flex-wrap -mx-4">
            @foreach ($data['items'] as $item)
            <div class="w-full md:w-1/2 p-4">
              <div class="mb-6">
                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewbox="0 0 32 32" fill="none">
                  <g clip-path="url(#clip0_231_2726)">
                    <path d="M16 0C7.17733 0 0 7.17733 0 16C0 24.8227 7.17733 32 16 32C24.8227 32 32 24.8227 32 16C32 7.17733 24.8227 0 16 0ZM26.5053 12.1613C25.7547 12.912 24.7373 13.3333 23.6773 13.3333H20.668L21.992 14.6573C22.4253 15.0907 22.668 15.6773 22.668 16.2893V18.0267C22.668 18.4453 22.5547 18.856 22.3387 19.2147L19.012 24.76C18.7987 25.116 18.4147 25.3333 18 25.3333H16.924C16.3827 25.3333 15.9107 24.9653 15.7787 24.4387L14.8547 20.74C14.7453 20.304 14.3547 19.9987 13.9053 19.9987H12.0027C10.5293 19.9987 9.336 18.8053 9.336 17.332V15.9387C9.336 15.1427 9.73333 14.4 10.396 13.9587L12.7373 12.3987C13.128 12.1387 13.588 11.9987 14.0573 11.9987H17.568C18.1773 11.9987 18.6707 11.5053 18.6707 10.896V9.788C18.6707 9.496 18.5547 9.21467 18.348 9.008L17.28 7.94C16.9227 7.58267 16.3667 7.51333 15.9333 7.77467L13.872 9.012C13.5227 9.22133 13.124 9.332 12.716 9.332H11.748C11.1533 9.332 10.6707 8.84933 10.6707 8.25467V7.15333C10.6707 6.84267 10.536 6.548 10.3027 6.34267L8.64267 4.89067C10.7533 3.48667 13.284 2.664 16.0027 2.664C21.4013 2.664 26.0507 5.896 28.1453 10.5213L26.5067 12.16L26.5053 12.1613Z" fill="currentColor"></path>
                  </g>
                  <defs><clippath><rect width="32" height="32" fill="white"></rect></clippath></defs>
                </svg>
              </div>
              <h2 class="text-4xl font-semibold mb-4 max-w-xs tracking-tight font-heading text-(--b-heading)">{{ $item['title'] }}</h2>
              <p class="text-(--b-text) text-lg font-medium max-w-xs tracking-tight">{{ $item['text'] }}</p>
            </div>
            @endforeach
            </div>
        </div>
        @endif
      </div>
    </div>
  </div>
</div>
