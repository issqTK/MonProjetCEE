<!-- resources/views/ThankYou.blade.php -->
<x-guest-layout>
    <section class="min-h-screen flex items-center justify-center bg-gradient-to-b from-gray-50 to-white px-4">
        <div class="bg-white rounded-2xl shadow-xl  text-center " style="padding: 20px">
            <!-- Animated checkmark -->
            <div class="flex justify-center mb-6">
                <div class="bg-green-100 rounded-full w-20 h-20 flex items-center justify-center animate-bounce">
                    <svg class="w-10 h-10 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
            </div>

            <!-- Heading -->
            <h1 class="text-3xl font-bold text-gray-800 mb-6">Merci !</h1>

            <!-- Description -->
            <p class="text-gray-600 mb-8">
                Votre demande d’éligibilité a été enregistrée avec succès.<br>
                <strong>Nous vous contacterons sous peu.</strong>
            </p>

            <!-- Button -->
            <a href="{{ route('welcome') }}"
               class="inline-block px-4 py-2 bg-blue-600 text-white font-semibold rounded-xl shadow hover:bg-blue-700 hover:shadow-lg transition duration-300">
                Retour à l'accueil
            </a>
        </div>
    </section>
</x-guest-layout>
