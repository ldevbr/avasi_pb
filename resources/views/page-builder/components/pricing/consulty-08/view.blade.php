<div class="px-8 md:px-24 overflow-x-clip">
    <div class="flex flex-wrap -m-4">
        <div class="w-full lg:w-1/3 p-4">
            @if ($elements['items'] && filled($data['items']))
            @foreach ($data['items'] as $item)
            <p class="tracking-tight text-(--b-accent) font-medium mb-6">{{ $item['text'] }}</p>
            @endforeach
            @endif
            <h1 class="font-heading tracking-tight text-4xl md:text-6xl font-medium mb-6 max-w-xs md:max-w-lg text-(--b-heading)">{{ $data['title'] }}</h1>
            <div class="w-full h-px bg-(--b-surface) mb-14"></div>
            <div class="flex items-center gap-2 flex-wrap">
                <div class="flex items-cener">
                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewbox="0 0 22 22" fill="none">
                        <path d="M9.70706 4.21267C10.0282 3.22436 11.4264 3.22436 11.7475 4.21267L12.8949 7.74387C13.0385 8.18586 13.4504 8.48511 13.9151 8.48511H17.628C18.6672 8.48511 19.0993 9.81488 18.2585 10.4257L15.2547 12.6081C14.8787 12.8813 14.7214 13.3654 14.865 13.8074L16.0124 17.3386C16.3335 18.327 15.2023 19.1488 14.3616 18.538L11.3578 16.3556C10.9818 16.0824 10.4727 16.0824 10.0967 16.3556L7.09293 18.538C6.25222 19.1488 5.12105 18.327 5.44217 17.3386L6.58953 13.8074C6.73314 13.3654 6.57581 12.8813 6.19984 12.6081L3.19602 10.4257C2.35531 9.81488 2.78738 8.48511 3.82655 8.48511H7.53948C8.00421 8.48511 8.41609 8.18586 8.5597 7.74387L9.70706 4.21267Z" fill="currentColor"></path>
                    </svg>
                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewbox="0 0 22 22" fill="none">
                        <path d="M9.70706 4.21267C10.0282 3.22436 11.4264 3.22436 11.7475 4.21267L12.8949 7.74387C13.0385 8.18586 13.4504 8.48511 13.9151 8.48511H17.628C18.6672 8.48511 19.0993 9.81488 18.2585 10.4257L15.2547 12.6081C14.8787 12.8813 14.7214 13.3654 14.865 13.8074L16.0124 17.3386C16.3335 18.327 15.2023 19.1488 14.3616 18.538L11.3578 16.3556C10.9818 16.0824 10.4727 16.0824 10.0967 16.3556L7.09293 18.538C6.25222 19.1488 5.12105 18.327 5.44217 17.3386L6.58953 13.8074C6.73314 13.3654 6.57581 12.8813 6.19984 12.6081L3.19602 10.4257C2.35531 9.81488 2.78738 8.48511 3.82655 8.48511H7.53948C8.00421 8.48511 8.41609 8.18586 8.5597 7.74387L9.70706 4.21267Z" fill="currentColor"></path>
                    </svg>
                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewbox="0 0 22 22" fill="none">
                        <path d="M9.70706 4.21267C10.0282 3.22436 11.4264 3.22436 11.7475 4.21267L12.8949 7.74387C13.0385 8.18586 13.4504 8.48511 13.9151 8.48511H17.628C18.6672 8.48511 19.0993 9.81488 18.2585 10.4257L15.2547 12.6081C14.8787 12.8813 14.7214 13.3654 14.865 13.8074L16.0124 17.3386C16.3335 18.327 15.2023 19.1488 14.3616 18.538L11.3578 16.3556C10.9818 16.0824 10.4727 16.0824 10.0967 16.3556L7.09293 18.538C6.25222 19.1488 5.12105 18.327 5.44217 17.3386L6.58953 13.8074C6.73314 13.3654 6.57581 12.8813 6.19984 12.6081L3.19602 10.4257C2.35531 9.81488 2.78738 8.48511 3.82655 8.48511H7.53948C8.00421 8.48511 8.41609 8.18586 8.5597 7.74387L9.70706 4.21267Z" fill="currentColor"></path>
                    </svg>
                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewbox="0 0 22 22" fill="none">
                        <path d="M9.70706 4.21267C10.0282 3.22436 11.4264 3.22436 11.7475 4.21267L12.8949 7.74387C13.0385 8.18586 13.4504 8.48511 13.9151 8.48511H17.628C18.6672 8.48511 19.0993 9.81488 18.2585 10.4257L15.2547 12.6081C14.8787 12.8813 14.7214 13.3654 14.865 13.8074L16.0124 17.3386C16.3335 18.327 15.2023 19.1488 14.3616 18.538L11.3578 16.3556C10.9818 16.0824 10.4727 16.0824 10.0967 16.3556L7.09293 18.538C6.25222 19.1488 5.12105 18.327 5.44217 17.3386L6.58953 13.8074C6.73314 13.3654 6.57581 12.8813 6.19984 12.6081L3.19602 10.4257C2.35531 9.81488 2.78738 8.48511 3.82655 8.48511H7.53948C8.00421 8.48511 8.41609 8.18586 8.5597 7.74387L9.70706 4.21267Z" fill="currentColor"></path>
                    </svg>
                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewbox="0 0 22 22" fill="none">
                        <path d="M9.70706 4.21267C10.0282 3.22436 11.4264 3.22436 11.7475 4.21267L12.8949 7.74387C13.0385 8.18586 13.4504 8.48511 13.9151 8.48511H17.628C18.6672 8.48511 19.0993 9.81488 18.2585 10.4257L15.2547 12.6081C14.8787 12.8813 14.7214 13.3654 14.865 13.8074L16.0124 17.3386C16.3335 18.327 15.2023 19.1488 14.3616 18.538L11.3578 16.3556C10.9818 16.0824 10.4727 16.0824 10.0967 16.3556L7.09293 18.538C6.25222 19.1488 5.12105 18.327 5.44217 17.3386L6.58953 13.8074C6.73314 13.3654 6.57581 12.8813 6.19984 12.6081L3.19602 10.4257C2.35531 9.81488 2.78738 8.48511 3.82655 8.48511H7.53948C8.00421 8.48511 8.41609 8.18586 8.5597 7.74387L9.70706 4.21267Z" fill="currentColor"></path>
                    </svg>
                </div>
                @if ($elements['items_2'] && filled($data['items_2']))
                @foreach ($data['items_2'] as $item)
                <p class="tracking-tight font-medium">{{ $item['text'] }}</p>
                @endforeach
                @endif
                </div>
        </div>
        <div class="w-full lg:w-2/3 p-4">
            <div class="flex lg:justify-end">
                <div class="overflow-x-auto">
                    <div class="flex gap-6">
                        @foreach ($data['plans'] as $item)
                        <div class="w-80 shrink-0">
                            <div class="bg-(--b-background) rounded-2xl border border-(--b-text)/20 p-7">
                                <p class="tracking-tight text-lg font-semibold text-center">{{ $item['name'] }}</p>
                                <p class="tracking-tight text-(--b-text) text-center mb-7">{{ $item['text'] }}</p>
                                <h2 class="font-heading tracking-tight mb-1 text-center text-(--b-heading)">{{ $item['period'] }}</h2>
                                <p class="tracking-tight text-(--b-text) text-sm text-center mb-10">{{ $item['extra_text'] }}</p>
                                <ul class="flex flex-col gap-4 mb-8">
                                    @foreach ($pb->lines($item['features']) as $line)
                                    <li class="flex items-center gap-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewbox="0 0 20 20" fill="none">
                                            <path d="M4.16667 10.8333L7.50001 14.1666L15.8333 5.83325" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                        </svg>
                                        <span class="tracking-tight font-medium">{{ $line }}</span>
                                    </li>
                                    @endforeach
                                    </ul>
                                @include('page-builder.partials.button', ['button' => $item['button'], 'class' => 'pb-btn-secondary h-16 w-full border px-5 py-4 inline-flex items-center justify-center tracking-tight font-bold'])
                            </div>
                        </div>
                        @endforeach
                        </div>
                </div>
            </div>
        </div>
    </div>
</div>
