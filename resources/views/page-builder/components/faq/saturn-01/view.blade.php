<div class="relative overflow-hidden overflow-x-clip">
  <div class="relative container px-4 mx-auto">
    <div class="max-w-5xl mx-auto">
      <div class="text-center mb-24">
        @if ($elements['badge'] && filled($data['badge']))
        <span class="inline-block py-1 px-3 mb-4 text-xs font-semibold text-(--b-accent) bg-(--b-accent)/10 rounded-full">{{ $data['badge'] }}</span>
        @endif
        <h1 class="font-heading text-5xl sm:text-6xl md:text-7xl font-bold text-(--b-heading)">{{ $data['title'] }}</h1>
      </div>
      <div class="pt-18 sm:pt-24 px-8 sm:px-20 pb-18 bg-(--b-background) rounded-4xl shadow-lg">
        @foreach ($data['questions'] as $item)
        <div class="flex cursor-pointer mb-8 pb-8 group w-full items-start justify-between border-b border-(--b-text)/20 text-left">
            <div class="max-w-xl pr-5">
                <h3 class="text-xl font-semibold text-(--b-heading)">{{ $item['question'] }}</h3>
                <div class="overflow-hidden h-0 duration-500">
                    <p class="text-lg text-(--b-text) mt-3">{{ $item['answer'] }}</p>
                </div>
            </div>
          <div class="pt-1">
            <span class="hidden relative top-3">
              <svg width="17" height="3" viewbox="0 0 17 3" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M15.4619 0.045166H1.46194C1.19673 0.045166 0.942374 0.150523 0.754838 0.338059C0.567302 0.525596 0.461945 0.77995 0.461945 1.04517C0.461945 1.31038 0.567302 1.56474 0.754838 1.75227C0.942374 1.93981 1.19673 2.04517 1.46194 2.04517H15.4619C15.7272 2.04517 15.9815 1.93981 16.1691 1.75227C16.3566 1.56474 16.4619 1.31038 16.4619 1.04517C16.4619 0.77995 16.3566 0.525596 16.1691 0.338059C15.9815 0.150523 15.7272 0.045166 15.4619 0.045166Z" fill="currentColor"></path>
              </svg>
            </span>
            <span class="relative top-1">
                <svg width="17" height="16" viewbox="0 0 17 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M15.4619 7H9.46194V1C9.46194 0.734784 9.35659 0.48043 9.16905 0.292893C8.98151 0.105357 8.72716 0 8.46194 0C8.19673 0 7.94237 0.105357 7.75484 0.292893C7.5673 0.48043 7.46194 0.734784 7.46194 1V7H1.46194C1.19673 7 0.942374 7.10536 0.754838 7.29289C0.567302 7.48043 0.461945 7.73478 0.461945 8C0.461945 8.26522 0.567302 8.51957 0.754838 8.70711C0.942374 8.89464 1.19673 9 1.46194 9H7.46194V15C7.46194 15.2652 7.5673 15.5196 7.75484 15.7071C7.94237 15.8946 8.19673 16 8.46194 16C8.72716 16 8.98151 15.8946 9.16905 15.7071C9.35659 15.5196 9.46194 15.2652 9.46194 15V9H15.4619C15.7272 9 15.9815 8.89464 16.1691 8.70711C16.3566 8.51957 16.4619 8.26522 16.4619 8C16.4619 7.73478 16.3566 7.48043 16.1691 7.29289C15.9815 7.10536 15.7272 7 15.4619 7Z" fill="black"></path>
                </svg>
            </span>
          </div>
        </div>
        @endforeach
        </div>
    </div>
  </div>
</div>
