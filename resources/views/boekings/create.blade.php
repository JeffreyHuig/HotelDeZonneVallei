<x-layout>
    <x-slot:heading>
        <div class="flex w-full">
            <a href="{{ route('hotelkamers.index') }}">
                <img src="/images/angle-left.svg" height="36px" width="36px" alt="Terug">
            </a>
            <p>
                Boeken
            </p>
        </div>
    </x-slot:heading>

    <div class="border-2 border-gray-900/10 rounded-lg py-3 px-2 w-3/5 mx-auto mb-4 bg-white">
        <form action="{{ route('dashboard') }}">
            <p class="font-semibold text-2xl mb-3">Boek een hotelkamer:</p>
            @csrf

            <div>
                <p class="font-semibold">Soort kamer:</p>
                <div class="flex flex-wrap gap-2 mt-2" id="room-type-filters">
                    <button
                        type="button"
                        data-room-type-id=""
                        class="room-type-filter border-2 rounded px-3 py-1 text-sm bg-gray-800 text-white border-gray-800"
                        aria-pressed="true">
                        Alle
                    </button>
                    @foreach ($kamertypes as $kamertype)
                        <button
                            type="button"
                            data-room-type-id="{{ $kamertype->id }}"
                            class="room-type-filter border-2 rounded px-3 py-1 text-sm border-gray-300 hover:border-gray-500"
                            aria-pressed="false"
                        >
                            {{ $kamertype->bezettingstype }}
                        </button>
                    @endforeach
                </div>
            </div>

            <div class="mt-4">
                <x-forms.select label="Beschikbare Kamers" name="kamers" id="kamer-select">
                    <option value="" selected>-- Kies een kamer --</option>
                    @foreach ($hotelkamers as $kamer)
                        <option value="{{ $kamer->id }}" data-bezetting-id="{{ $kamer->bezetting_id }}">
                            Kamer {{ $kamer->kamernummer }}
                        </option>
                    @endforeach
                </x-forms.select>
                <p id="no-rooms-message" class="mt-2 text-sm text-gray-500 hidden">Geen beschikbare kamers voor dit kamertype.</p>
            </div>

            <div class="flex items-center gap-4 mt-6">
                <x-primary-button>{{ __('Boek kamer') }}</x-primary-button>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const filterButtons = Array.from(document.querySelectorAll('.room-type-filter'));
            const select = document.getElementById('kamer-select');
            const noRoomsMessage = document.getElementById('no-rooms-message');

            if (!select || filterButtons.length === 0) {
                return;
            }

            const options = Array.from(select.querySelectorAll('option[data-bezetting-id]'));

            function setActiveButton(activeButton) {
                filterButtons.forEach((button) => {
                    const isActive = button === activeButton;
                    button.setAttribute('aria-pressed', isActive ? 'true' : 'false');
                    button.classList.toggle('bg-gray-800', isActive);
                    button.classList.toggle('text-white', isActive);
                    button.classList.toggle('border-gray-800', isActive);
                    button.classList.toggle('border-gray-300', !isActive);
                });
            }

            function filterRooms(typeId) {
                let visibleCount = 0;

                options.forEach((option) => {
                    const matches = !typeId || option.dataset.bezettingId === typeId;
                    option.hidden = !matches;
                    option.disabled = !matches;

                    if (matches) {
                        visibleCount++;
                    }
                });

                if (select.value) {
                    const selectedOption = select.options[select.selectedIndex];
                    if (selectedOption && selectedOption.dataset.bezettingId && selectedOption.disabled) {
                        select.value = '';
                    }
                }

                noRoomsMessage.classList.toggle('hidden', visibleCount !== 0);
            }

            filterButtons.forEach((button) => {
                button.addEventListener('click', function () {
                    setActiveButton(button);
                    filterRooms(button.dataset.roomTypeId || '');
                });
            });
        });
    </script>

</x-layout>