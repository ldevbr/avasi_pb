<div class="overflow-x-clip">
        <div class="pb-container">
            <div class="text-center mb-20">
                <h1 class="pb-title text-(--b-heading) mb-6">{{ $data['title'] }}</h1>
                @if ($elements['subtitle'] && filled($data['subtitle']))
                <p class="pb-lead text-(--b-heading) opacity-80">{{ $data['subtitle'] }}</p>
                @endif
            </div>
            <div class="max-w-4xl mx-auto">
                @foreach ($data['questions'] as $item)
                <div class="pb-card flex w-full py-6 px-8 mb-4 items-start justify-between text-left bg-(--b-heading) shadow-md text-(--b-background)">
                    <div class="pr-5">
                        <h5 class="pb-heading text-(--b-background)">{{ $item['question'] }}</h5>
                        <div class="duration-500">
                            <p class="text-(--b-background) mt-4">{{ $item['answer'] }}</p>
                        </div>
                    </div>
                    <span class="shrink-0">
                        <div>
                            <svg width="24" height="24" viewbox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M12 5.69995V18.3" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                <path d="M5.69995 12H18.3" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                          </div>
                          <div>
                            <svg width="24" height="24" viewbox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M5.69995 12H18.3" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                          </div>
                    </span>
                </div>
                @endforeach
                <div class="pb-card sm:flex py-10 px-5 sm:px-10 bg-(--b-heading)/10">
                    <div class="mb-4 sm:mb-0 sm:mr-6">
                        <svg width="48" height="48" viewbox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M0 8C0 3.58172 3.58172 0 8 0H40C44.4183 0 48 3.58172 48 8V40C48 44.4183 44.4183 48 40 48H8C3.58172 48 0 44.4183 0 40V8Z" fill="white"></path>
                            <path d="M13.676 15.5617C11.7951 17.8602 10.6666 20.7983 10.6666 24C10.6666 27.2017 11.7951 30.1399 13.6761 32.4384L18.9201 27.1944C18.3372 26.2694 18 25.1741 18 24C18 22.826 18.3372 21.7307 18.92 20.8057L13.676 15.5617Z" fill="currentColor"></path>
                            <path d="M15.5616 13.6761L20.8056 18.9201C21.7306 18.3372 22.8259 18 24 18C25.174 18 26.2694 18.3372 27.1943 18.9201L32.4383 13.6761C30.1398 11.7952 27.2017 10.6667 24 10.6667C20.7982 10.6667 17.8601 11.7952 15.5616 13.6761Z" fill="currentColor"></path>
                            <path d="M34.3239 15.5618L29.0799 20.8058C29.6628 21.7307 30 22.826 30 24C30 25.1741 29.6627 26.2694 29.0799 27.1944L34.3238 32.4384C36.2048 30.1399 37.3333 27.2017 37.3333 24C37.3333 20.7983 36.2048 17.8602 34.3239 15.5618Z" fill="currentColor"></path>
                            <path d="M32.4382 34.324L27.1942 29.08C26.2693 29.6628 25.174 30 24 30C22.8259 30 21.7307 29.6628 20.8057 29.08L15.5617 34.324C17.8602 36.2049 20.7983 37.3333 24 37.3333C27.2016 37.3333 30.1397 36.2049 32.4382 34.324Z" fill="currentColor"></path>
                        </svg>
                    </div>
                    <div>
                        @if ($elements['extra_text'] && filled($data['extra_text']))
                        <h5 class="mb-4 text-(--b-heading)">{{ $data['extra_text'] }}</h5>
                        @endif
                        <p>
                            @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
                            <span>{{ $data['extra_text_2'] }}</span>
                            @endif
                            @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-link inline-block'])
                            @if ($elements['note'] && filled($data['note']))
                            <span>{{ $data['note'] }}</span>
                            @endif
                            @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
                            <span class="text-(--b-heading)">{{ $data['extra_text_3'] }}</span>
                            @endif
                            @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
                            <span>{{ $data['extra_text_4'] }}</span>
                            @endif
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
