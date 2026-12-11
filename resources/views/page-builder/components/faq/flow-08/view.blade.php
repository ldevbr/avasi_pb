<div class="overflow-x-clip">
        <div class="container mx-auto px-4">
            <div class="flex mb-4 items-center">
                <svg width="8" height="8" viewbox="0 0 8 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="4" cy="4" r="4" fill="currentColor"></circle>
                </svg>
                @if ($elements['badge'] && filled($data['badge']))
                <span class="inline-block ml-2 text-sm font-medium text-(--b-heading)">{{ $data['badge'] }}</span>
                @endif
            </div>
            <div class="border-t border-(--b-text)/25 pt-16">
                <div class="flex flex-wrap -mx-4">
                    <div class="w-full lg:w-1/2 px-4 mb-16 lg:mb-0">
                        <div class="flex flex-col h-full max-w-sm sm:max-w-lg">
                            <h1 class="font-heading text-4xl sm:text-6xl text-(--b-heading) mb-16">{{ $data['title'] }}</h1>
                            <div class="mt-auto">
                                <div class="mb-8">
                                    <svg width="48" height="48" viewbox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M0 8C0 3.58172 3.58172 0 8 0H40C44.4183 0 48 3.58172 48 8V40C48 44.4183 44.4183 48 40 48H8C3.58172 48 0 44.4183 0 40V8Z" fill="currentColor"></path>
                                        <path d="M13.676 15.5617C11.7951 17.8602 10.6666 20.7983 10.6666 24C10.6666 27.2017 11.7951 30.1398 13.6761 32.4383L18.9201 27.1943C18.3372 26.2694 18 25.174 18 24C18 22.8259 18.3372 21.7306 18.92 20.8057L13.676 15.5617Z" fill="currentColor"></path>
                                        <path d="M15.5616 13.6761L20.8056 18.9201C21.7306 18.3372 22.8259 18 24 18C25.174 18 26.2694 18.3372 27.1943 18.9201L32.4383 13.6761C30.1398 11.7951 27.2017 10.6666 24 10.6666C20.7982 10.6666 17.8601 11.7951 15.5616 13.6761Z" fill="currentColor"></path>
                                        <path d="M34.3239 15.5617L29.0799 20.8057C29.6628 21.7307 30 22.8259 30 24C30 25.174 29.6627 26.2693 29.0799 27.1943L34.3238 32.4383C36.2048 30.1398 37.3333 27.2017 37.3333 24C37.3333 20.7983 36.2048 17.8602 34.3239 15.5617Z" fill="currentColor"></path>
                                        <path d="M32.4382 34.3239L27.1942 29.0799C26.2693 29.6628 25.174 30 24 30C22.8259 30 21.7307 29.6628 20.8057 29.0799L15.5617 34.3239C17.8602 36.2048 20.7983 37.3333 24 37.3333C27.2016 37.3333 30.1397 36.2048 32.4382 34.3239Z" fill="currentColor"></path>
                                    </svg>
                                </div>
                                <div>
                                    @if ($elements['subtitle'] && filled($data['subtitle']))
                                    <h5 class="text-xl font-medium text-(--b-heading) mb-4">{{ $data['subtitle'] }}</h5>
                                    @endif
                                    <p class="text-(--b-heading)">
                                        @if ($elements['extra_text'] && filled($data['extra_text']))
                                        <span class="opacity-80">{{ $data['extra_text'] }}</span>
                                        @endif
                                        @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'inline-block text-(--b-heading) font-medium underline'])
                                        @if ($elements['note'] && filled($data['note']))
                                        <span class="opacity-80">{{ $data['note'] }}</span>
                                        @endif
                                        @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
                                        <span class="text-(--b-heading) font-medium">{{ $data['extra_text_2'] }}</span>
                                        @endif
                                        @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
                                        <span class="opacity-80">{{ $data['extra_text_3'] }}</span>
                                        @endif
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="w-full lg:w-1/2 px-4">
                        <div>
                            <span class="flex w-full py-6 px-8 mb-4 items-start justify-between text-left bg-(--b-heading) shadow-md rounded-2xl text-(--b-background)">
                                <div class="pr-5">
                                    @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
                                    <h5 class="text-lg font-medium text-(--b-heading)">{{ $data['extra_text_4'] }}</h5>
                                    @endif
                                    @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
                                    <div class="overflow-hidden h-0 duration-500">
                                        <p class="text-(--b-background) mt-4">{{ $data['extra_text_5'] }}</p>
                                    </div>
                                    @endif
                                </div>
                                <span class="shrink-0">
                                    <div>
                                        <svg width="24" height="24" viewbox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M12 5.69995V18.3" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                            <path d="M5.69995 12H18.3" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                        </svg>
                                      </div>
                                      <div class="hidden">
                                        <svg width="24" height="24" viewbox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M5.69995 12H18.3" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                        </svg>
                                      </div>
                                </span>
                            </span>
                            <span class="flex w-full py-6 px-8 mb-4 items-start justify-between text-left bg-(--b-heading) shadow-md rounded-2xl text-(--b-background)">
                                <div class="pr-5">
                                    @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
                                    <h5 class="text-lg font-medium text-(--b-heading)">{{ $data['extra_text_6'] }}</h5>
                                    @endif
                                    @if ($elements['extra_text_7'] && filled($data['extra_text_7']))
                                    <div class="overflow-hidden h-0 duration-500">
                                        <p class="text-(--b-background) mt-4">{{ $data['extra_text_7'] }}</p>
                                    </div>
                                    @endif
                                </div>
                                <span class="shrink-0">
                                    <div>
                                        <svg width="24" height="24" viewbox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M12 5.69995V18.3" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                            <path d="M5.69995 12H18.3" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                        </svg>
                                      </div>
                                      <div class="hidden">
                                        <svg width="24" height="24" viewbox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M5.69995 12H18.3" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                        </svg>
                                      </div>
                                </span>
                            </span>
                            <span class="flex w-full py-6 px-8 mb-4 items-start justify-between text-left bg-(--b-heading) shadow-md rounded-2xl text-(--b-background)">
                                <div class="pr-5">
                                    @if ($elements['extra_text_8'] && filled($data['extra_text_8']))
                                    <h5 class="text-lg font-medium text-(--b-heading)">{{ $data['extra_text_8'] }}</h5>
                                    @endif
                                    @if ($elements['extra_text_9'] && filled($data['extra_text_9']))
                                    <div class="overflow-hidden h-0 duration-500">
                                        <p class="text-(--b-background) mt-4">{{ $data['extra_text_9'] }}</p>
                                    </div>
                                    @endif
                                </div>
                                <span class="shrink-0">
                                    <div>
                                        <svg width="24" height="24" viewbox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M12 5.69995V18.3" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                            <path d="M5.69995 12H18.3" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                        </svg>
                                      </div>
                                      <div class="hidden">
                                        <svg width="24" height="24" viewbox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M5.69995 12H18.3" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                        </svg>
                                      </div>
                                </span>
                            </span>
                            <span class="flex w-full py-6 px-8 mb-4 items-start justify-between text-left bg-(--b-heading) shadow-md rounded-2xl text-(--b-background)">
                                <div class="pr-5">
                                    @if ($elements['extra_text_10'] && filled($data['extra_text_10']))
                                    <h5 class="text-lg font-medium text-(--b-heading)">{{ $data['extra_text_10'] }}</h5>
                                    @endif
                                    @if ($elements['extra_text_11'] && filled($data['extra_text_11']))
                                    <div class="overflow-hidden h-0 duration-500">
                                        <p class="text-(--b-background) mt-4">{{ $data['extra_text_11'] }}</p>
                                    </div>
                                    @endif
                                </div>
                                <span class="shrink-0">
                                    <div>
                                        <svg width="24" height="24" viewbox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M12 5.69995V18.3" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                            <path d="M5.69995 12H18.3" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                        </svg>
                                      </div>
                                      <div class="hidden">
                                        <svg width="24" height="24" viewbox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M5.69995 12H18.3" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                        </svg>
                                      </div>
                                </span>
                            </span>
                            <span class="flex w-full py-6 px-8 mb-4 items-start justify-between text-left bg-(--b-heading) shadow-md rounded-2xl text-(--b-background)">
                                <div class="pr-5">
                                    @if ($elements['extra_text_12'] && filled($data['extra_text_12']))
                                    <h5 class="text-lg font-medium text-(--b-heading)">{{ $data['extra_text_12'] }}</h5>
                                    @endif
                                    @if ($elements['extra_text_13'] && filled($data['extra_text_13']))
                                    <div class="overflow-hidden h-0 duration-500">
                                        <p class="text-(--b-background) mt-4">{{ $data['extra_text_13'] }}</p>
                                    </div>
                                    @endif
                                </div>
                                <span class="shrink-0">
                                    <div>
                                        <svg width="24" height="24" viewbox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M12 5.69995V18.3" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                            <path d="M5.69995 12H18.3" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                        </svg>
                                      </div>
                                      <div class="hidden">
                                        <svg width="24" height="24" viewbox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M5.69995 12H18.3" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                        </svg>
                                      </div>
                                </span>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
