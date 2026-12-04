<x-layout>
    <x-slot:heading>
        Home
    </x-slot:heading>

    <div class="border-2 border-gray-900/10 rounded-lg py-3 px-2 w-9/10 flex flex-col mx-auto bg-white">
        <div class="mx-auto mb-4">
            <p class="text-lg font-semibold">Hotelinformatie:</p>
        </div>
        <div class="flex w-full">
            <div class="w-1/2 mx-1">
                <div class="grid grid-cols-10 grid-rows-6 gap-4">
                    <div class="col-span-3"><p class="font-semibold">Inchecken:</p></div>
                    <div class="col-start-4 col-span-7"><p>Vanaf 14:00u</p></div>
                    <div class="col-span-3 row-start-2"><p class="font-semibold">Parkeren:</p></div>
                    <div class="col-start-4 col-span-7"><p>Gratis parkeren op basis van beschikbaarheid</p></div>
                    <div class="col-span-3 row-start-3"><p class="font-semibold">Minimumleeftijd:</p></div>
                    <div class="col-start-4 col-span-7"><p>De minimumleeftijd om in te checken is 18+</p></div>
                    <div class="col-span-3 row-start-4"><p class="font-semibold">Kinderen:</p></div>
                    <div class="col-start-4 col-span-7"><p>1 babybed per kamer (t/m 3 jr.) o.b.v. beschikbaarheid</p></div>
                    <div class="col-span-3 row-start-5"><p class="font-semibold">Huisdieren:</p></div>
                    <div class="col-start-4 col-span-7"><p>Huisdieren zijn niet toegestaan</p></div>
                    <div class="col-span-3 row-start-6"><p class="font-semibold">Roken:</p></div>
                    <div class="col-start-4 col-span-7"><p>Het gehele hotel is rookvrij</p></div>
                </div>
            </div>
            <div class="w-1/2 mx-1">
                <div class="grid grid-cols-10 grid-rows-6 gap-4">
                    <div class="col-span-3"><p class="font-semibold">Uitchecken:</p></div>
                    <div class="col-start-4 col-span-7"><p>Tot 12:00u</p></div>
                    <div class="col-span-3 row-start-2"><p class="font-semibold">Aantal kamers:</p></div>
                    <div class="col-start-4 col-span-7"><p>65 hotelkamers</p></div>
                    <div class="col-span-3 row-start-3"><p class="font-semibold">Groepen:</p></div>
                    <div class="col-start-4 col-span-7"><p>Vanaf 9+ kamers gelden groepsreserveringsvoorwaarden</p></div>
                    <div class="col-span-3 row-start-4"><p class="font-semibold">Mindervaliden:</p></div>
                    <div class="col-start-4 col-span-7"><p>Informeer bij het hotel naar de mogelijkheden</p></div>
                    <div class="col-span-3 row-start-5"><p class="font-semibold">Gesproken talen:</p></div>
                    <div class="col-start-4 col-span-7"><p>Nederlands en Engels</p></div>
                    <div class="col-span-3 row-start-6"><p class="font-semibold">Betalen in hotel:</p></div>
                    <div class="col-start-4 col-span-7"><p>Contant, Amex, Mastercard, Visa en Maestro (PIN)</p></div>
                </div>
            </div>
        </div>
    </div>

    <div class="rounded-lg py-3 px-2 w-4/5 flex flex-col mx-auto">
        <div class="mx-auto mb-4">
            <p class="text-lg font-semibold">Faciliteiten:</p>
        </div>
        <div class="grid grid-cols-12 auto-cols-auto min-w-max gap-x-3 gap-y-2 px-2">
            @foreach ($facilities as $facility)
            <div class="flex col-span-3">
                <div class="bg-white p-2 col-span-1">
                    <img src="/images/{{ $facility->icon }}" alt="Icon">
                </div>
                <p class="col-span-2 my-auto ml-2">{{$facility->name}}</p>
            </div>
            @endforeach
        </div>
        <div class="bg-white ml-auto mr-auto mt-8 -mb-8 w-1/5">
            <p class="font-bold">{{$facility->name}}</p>
        </div>
    </div>

</x-layout>