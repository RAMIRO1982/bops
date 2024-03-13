<div>
    <button class="inline-block relative" title="Solicitudes Activas" data-te-toggle="modal"
            data-te-target="#showSupplierRequestModal"
            data-te-ripple-init
            data-te-ripple-color="light">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-gray-700" fill="none"
             viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
        </svg>
        @if($unreadNotifications)
            <span
                class="animate-ping absolute top-1 right-1.5 block h-1 w-1 rounded-full ring-2 ring-green-400 bg-green-600"></span>
        @endif
    </button>

    <!-- Modal -->
    <div
        data-te-modal-init
        class="fixed left-0 top-0 z-[1055] hidden h-full w-full overflow-y-auto overflow-x-hidden outline-none"
        id="showSupplierRequestModal"
        tabindex="-1"
        aria-labelledby="showSupplierRequestModalLabel"
        aria-modal="true"
        role="dialog">
        <div
            data-te-modal-dialog-ref
            class="pointer-events-none relative w-auto translate-y-[-50px] opacity-0 transition-all duration-300 ease-in-out min-[576px]:mx-auto min-[576px]:mt-7 min-[576px]:max-w-[500px] min-[992px]:max-w-[800px]">
            <div
                class="pointer-events-auto relative flex w-full flex-col rounded-md border-none bg-white bg-clip-padding text-current shadow-lg outline-none dark:bg-neutral-600">
                <div
                    class="text-right flex-shrink-0 items-center justify-between rounded-t-md border-b-2 border-neutral-100 border-opacity-100 p-4 dark:border-opacity-50">
                    <!--Close button-->
                    <button
                        type="button"
                        class="box-content rounded-none border-none hover:no-underline hover:opacity-75 focus:opacity-100 focus:shadow-none focus:outline-none"
                        data-te-modal-dismiss
                        aria-label="Close">
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke-width="1.5"
                            stroke="currentColor"
                            class="h-6 w-6">
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                <!--Modal body-->
                <div class="relative p-4">

                    <div class="relative border overflow-x-auto shadow-md sm:rounded-lg">
                        <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                            <caption
                                class="p-5 text-lg font-semibold text-left text-gray-900 bg-white dark:text-white dark:bg-gray-800">
                                Solicitudes Recibidas
                            </caption>
                            <thead
                                class="text-xs text-gray-700 uppercase bg-gray-100 dark:bg-gray-700 dark:text-gray-400">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-center">
                                    Contacto
                                </th>
                                <th scope="col" class="px-6 py-3 text-center">
                                    Segmento
                                </th>
                                <th scope="col" class="px-6 py-3 text-center">
                                    Descripción
                                </th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                <td class="px-3 py-4">
                                    <div class="font-bold">John Doe</div>
                                    <div class="font-bold">Doe Company</div>
                                    <div class="font-bold">john.doe@doe.com</div>
                                    <div class="font-bold">+54 9 11 1234-5678</div>
                                </td>
                                <td class="text-center px-3 py-4">
                                    Web Development
                                </td>
                                <td class="px-3 py-4">
                                    Lorem ipsum dolor sit amet, consectetur adipisicing elit. Cum
                                    deserunt dolor eaque eius impedit in ipsam iste iure laboriosam,
                                    modi natus nostrum obcaecati pariatur quo quod ratione suscipit
                                    vero voluptatum.
                                    <div
                                        class="font-bold">{{ now()->subDays(5)->format('d/m/Y H:i') }}</div>
                                </td>
                            </tr>
                            {{--                            @if(auth()->check())--}}
                            {{--                                @foreach(auth()->user()->receivedSupplierRequests() as $segment)--}}
                            {{--                                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">--}}
                            {{--                                        <th scope="row"--}}
                            {{--                                            class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">--}}
                            {{--                                            {{ $segment->pivot->user->name }}--}}
                            {{--                                        </th>--}}
                            {{--                                        <td class="px-6 py-4">--}}
                            {{--                                            {{ $segment->pivot->user->company }}--}}
                            {{--                                        </td>--}}
                            {{--                                        <td class="px-6 py-4">--}}
                            {{--                                            {{ $segment->pivot->user->email }}--}}
                            {{--                                        </td>--}}
                            {{--                                        <td class="px-6 py-4">--}}
                            {{--                                            {{ $segment->pivot->phone }}--}}
                            {{--                                        </td>--}}
                            {{--                                        <td class="px-6 py-4">--}}
                            {{--                                            {{ $segment->name }}--}}
                            {{--                                        </td>--}}
                            {{--                                        <td class="px-6 py-4">--}}
                            {{--                                            {{ $segment->pivot->description }}--}}
                            {{--                                            <div--}}
                            {{--                                                class="font-bold">{{ $segment->pivot->created_at->format('d/m/Y H:i') }}</div>--}}
                            {{--                                        </td>--}}
                            {{--                                    </tr>--}}
                            {{--                                @endforeach--}}
                            {{--                            @endif--}}
                            </tbody>
                        </table>
                    </div>
                    <livewire:show-sent-notification-list/>
                </div>
            </div>
        </div>
    </div>
</div>
