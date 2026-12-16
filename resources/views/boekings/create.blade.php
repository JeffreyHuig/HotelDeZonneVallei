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
        <p class="font-semibold text-2xl mb-3">Boek een hotelkamer:</p>
        <form action="{{ route('dashboard') }}" >
            @csrf

            <div>
                <x-forms.select label="Kamertype" name="kamertype">
                    @foreach ( $kamertypes as $kamertype)
                        <option value="">{{ $kamertype->bezettingstype }}</option>
                    @endforeach
                </x-forms.select>
            </div>

            {{-- <div>
                <x-input-label for="gastnummer" value="gastnummer" />
                
            </div> --}}
            
            {{-- <div>
                <x-input-label for="hotelkamer" value="hotelkamer" />
                <x-text-input id="hotelkamer" name="hotelkamer" class="mt-1 block" type="select" 
                    :value="old('hotelkamer', $hotelkamers->kamernummer)" 
                    required autofocus autocomplete="kamernummer"/>
                <x-input-error class="mt-2" :messages="$errors->get('hotelkamer')" />
            </div> --}}

            <div class="flex items-center gap-4 mt-5">
                <x-primary-button>{{ __('Boek kamer') }}</x-primary-button>
            </div>
        </form>
    </div>

</x-layout>