<div class="relative overflow-hidden overflow-x-clip">
  <div class="relative container px-4 mx-auto">
    <div class="max-w-7xl mx-auto">
      <div class="text-center mb-24">
        @if ($elements['badge'] && filled($data['badge']))
        <span class="inline-block py-1 px-3 mb-4 text-xs font-semibold text-(--b-accent) bg-(--b-accent)/10 rounded-full">{{ $data['badge'] }}</span>
        @endif
        <h1 class="font-heading text-5xl sm:text-6xl md:text-7xl font-bold text-(--b-heading)">{{ $data['title'] }}</h1>
      </div>
      <div class="flex flex-wrap -mx-4">
        @foreach ($data['questions'] as $item)
        <div class="w-full lg:w-1/2 px-4 mb-6 lg:mb-0">
          <div class="px-8 py-10 mb-6 bg-(--b-background) rounded-3xl shadow-lg">
            <div class="flex cursor-pointer group w-full items-start justify-between text-left">
              <div class="max-w-xl pr-5">
                <h3 class="text-xl font-semibold text-(--b-heading)">{{ $item['question'] }}</h3>
                <div class="overflow-hidden h-0 duration-500">
                    <p class="text-lg text-(--b-text) mt-3">{{ $item['answer'] }}</p>
                </div>
              </div>
              <div>
                <span class="flex h-9 w-9 items-center justify-center rounded-full">
                    <div class="hidden">
                      <svg width="17" height="3" viewbox="0 0 17 3" fill="none" xmlns="http://www.w3.org/2000/svg">
                          <path d="M15.4619 0.045166H1.46194C1.19673 0.045166 0.942374 0.150523 0.754838 0.338059C0.567302 0.525596 0.461945 0.77995 0.461945 1.04517C0.461945 1.31038 0.567302 1.56474 0.754838 1.75227C0.942374 1.93981 1.19673 2.04517 1.46194 2.04517H15.4619C15.7272 2.04517 15.9815 1.93981 16.1691 1.75227C16.3566 1.56474 16.4619 1.31038 16.4619 1.04517C16.4619 0.77995 16.3566 0.525596 16.1691 0.338059C15.9815 0.150523 15.7272 0.045166 15.4619 0.045166Z" fill="currentColor"></path>
                      </svg>
                    </div>
                    <div>
                      <svg width="14" height="14" viewbox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12.8334 6.16671H7.83337V1.16671C7.83337 0.945694 7.74558 0.733732 7.5893 0.577452C7.43302 0.421172 7.22105 0.333374 7.00004 0.333374C6.77903 0.333374 6.56707 0.421172 6.41079 0.577452C6.2545 0.733732 6.16671 0.945694 6.16671 1.16671V6.16671H1.16671C0.945694 6.16671 0.733732 6.2545 0.577452 6.41079C0.421172 6.56707 0.333374 6.77903 0.333374 7.00004C0.333374 7.22105 0.421172 7.43302 0.577452 7.5893C0.733732 7.74558 0.945694 7.83337 1.16671 7.83337H6.16671V12.8334C6.16671 13.0544 6.2545 13.2663 6.41079 13.4226C6.56707 13.5789 6.77903 13.6667 7.00004 13.6667C7.22105 13.6667 7.43302 13.5789 7.5893 13.4226C7.74558 13.2663 7.83337 13.0544 7.83337 12.8334V7.83337H12.8334C13.0544 7.83337 13.2663 7.74558 13.4226 7.5893C13.5789 7.43302 13.6667 7.22105 13.6667 7.00004C13.6667 6.77903 13.5789 6.56707 13.4226 6.41079C13.2663 6.2545 13.0544 6.16671 12.8334 6.16671Z" fill="currentColor"></path>
                      </svg>
                    </div>
                </span>
              </div>
            </div>
          </div>
          <div class="px-8 py-10 mb-6 bg-(--b-background) rounded-3xl shadow-lg">
            <div class="flex cursor-pointer group w-full items-start justify-between text-left">
              <div class="max-w-xl pr-5">
                <h3 class="text-xl font-semibold text-(--b-heading)">{{ $item['extra_text'] }}</h3>
                <div class="overflow-hidden h-0 duration-500">
                    <p class="text-lg text-(--b-text) mt-3">{{ $item['extra_text_2'] }}</p>
                </div>
              </div>
              <div>
                <span class="flex h-9 w-9 items-center justify-center rounded-full">
                    <div class="hidden">
                      <svg width="17" height="3" viewbox="0 0 17 3" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M15.4619 0.045166H1.46194C1.19673 0.045166 0.942374 0.150523 0.754838 0.338059C0.567302 0.525596 0.461945 0.77995 0.461945 1.04517C0.461945 1.31038 0.567302 1.56474 0.754838 1.75227C0.942374 1.93981 1.19673 2.04517 1.46194 2.04517H15.4619C15.7272 2.04517 15.9815 1.93981 16.1691 1.75227C16.3566 1.56474 16.4619 1.31038 16.4619 1.04517C16.4619 0.77995 16.3566 0.525596 16.1691 0.338059C15.9815 0.150523 15.7272 0.045166 15.4619 0.045166Z" fill="currentColor"></path>
                      </svg>
                    </div>
                    <div>
                      <svg width="14" height="14" viewbox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12.8334 6.16671H7.83337V1.16671C7.83337 0.945694 7.74558 0.733732 7.5893 0.577452C7.43302 0.421172 7.22105 0.333374 7.00004 0.333374C6.77903 0.333374 6.56707 0.421172 6.41079 0.577452C6.2545 0.733732 6.16671 0.945694 6.16671 1.16671V6.16671H1.16671C0.945694 6.16671 0.733732 6.2545 0.577452 6.41079C0.421172 6.56707 0.333374 6.77903 0.333374 7.00004C0.333374 7.22105 0.421172 7.43302 0.577452 7.5893C0.733732 7.74558 0.945694 7.83337 1.16671 7.83337H6.16671V12.8334C6.16671 13.0544 6.2545 13.2663 6.41079 13.4226C6.56707 13.5789 6.77903 13.6667 7.00004 13.6667C7.22105 13.6667 7.43302 13.5789 7.5893 13.4226C7.74558 13.2663 7.83337 13.0544 7.83337 12.8334V7.83337H12.8334C13.0544 7.83337 13.2663 7.74558 13.4226 7.5893C13.5789 7.43302 13.6667 7.22105 13.6667 7.00004C13.6667 6.77903 13.5789 6.56707 13.4226 6.41079C13.2663 6.2545 13.0544 6.16671 12.8334 6.16671Z" fill="currentColor"></path>
                      </svg>
                    </div>
                </span>
              </div>
            </div>
          </div>
          <div class="px-8 py-10 bg-(--b-background) rounded-3xl shadow-lg">
            <div class="flex cursor-pointer group w-full items-start justify-between text-left">
              <div class="max-w-xl pr-5">
                <h3 class="text-xl font-semibold text-(--b-heading)">{{ $item['extra_text_3'] }}</h3>
                <div class="overflow-hidden h-0 duration-500">
                    <p class="text-lg text-(--b-text) mt-3">{{ $item['extra_text_4'] }}</p>
                </div>
              </div>
              <div>
                <span class="flex h-9 w-9 items-center justify-center rounded-full">
                    <div class="hidden">
                      <svg width="17" height="3" viewbox="0 0 17 3" fill="none" xmlns="http://www.w3.org/2000/svg">
                          <path d="M15.4619 0.045166H1.46194C1.19673 0.045166 0.942374 0.150523 0.754838 0.338059C0.567302 0.525596 0.461945 0.77995 0.461945 1.04517C0.461945 1.31038 0.567302 1.56474 0.754838 1.75227C0.942374 1.93981 1.19673 2.04517 1.46194 2.04517H15.4619C15.7272 2.04517 15.9815 1.93981 16.1691 1.75227C16.3566 1.56474 16.4619 1.31038 16.4619 1.04517C16.4619 0.77995 16.3566 0.525596 16.1691 0.338059C15.9815 0.150523 15.7272 0.045166 15.4619 0.045166Z" fill="currentColor"></path>
                      </svg>
                    </div>
                    <div>
                      <svg width="14" height="14" viewbox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12.8334 6.16671H7.83337V1.16671C7.83337 0.945694 7.74558 0.733732 7.5893 0.577452C7.43302 0.421172 7.22105 0.333374 7.00004 0.333374C6.77903 0.333374 6.56707 0.421172 6.41079 0.577452C6.2545 0.733732 6.16671 0.945694 6.16671 1.16671V6.16671H1.16671C0.945694 6.16671 0.733732 6.2545 0.577452 6.41079C0.421172 6.56707 0.333374 6.77903 0.333374 7.00004C0.333374 7.22105 0.421172 7.43302 0.577452 7.5893C0.733732 7.74558 0.945694 7.83337 1.16671 7.83337H6.16671V12.8334C6.16671 13.0544 6.2545 13.2663 6.41079 13.4226C6.56707 13.5789 6.77903 13.6667 7.00004 13.6667C7.22105 13.6667 7.43302 13.5789 7.5893 13.4226C7.74558 13.2663 7.83337 13.0544 7.83337 12.8334V7.83337H12.8334C13.0544 7.83337 13.2663 7.74558 13.4226 7.5893C13.5789 7.43302 13.6667 7.22105 13.6667 7.00004C13.6667 6.77903 13.5789 6.56707 13.4226 6.41079C13.2663 6.2545 13.0544 6.16671 12.8334 6.16671Z" fill="currentColor"></path>
                      </svg>
                    </div>
                </span>
              </div>
            </div>
          </div>
        </div>
        @endforeach
        </div>
    </div>
  </div>
</div>
