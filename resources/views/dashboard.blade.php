<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            CREDIT MANAGEMENT FOR PHARMACEUTICAL CLIENTS
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Home Section -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-bold mb-2">Welcome to Credit Management for Pharmaceutical Clients</h3>
                <p>We provide financial support and credit management to help you achieve your goals.</p>
            </div>

            <!-- About Us Section -->
            <div id="about" class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-bold mb-2">About Us</h3>
                <p>Finance and Credit Care is dedicated to offering loans, credit evaluation, and financial advisory services.</p>
            </div>

            <!-- Apply for Loan Section -->
            <div id="apply" class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 text-center">
                <h3 class="text-lg font-bold mb-4">Apply for Loan</h3>

                <a href="{{ route('loan.apply') }}" 
                   class="inline-block bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-6 rounded-lg shadow-lg transition transform hover:scale-105">
                    Click here to apply
                </a>
            </div>

            <!-- Contact Us Section -->
            <div id="contact" class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-bold mb-2">Contact Us</h3>
                <p>Email: support@financecreditcare.com</p>
                <p>Phone: +254 700 123 456</p>
            </div>

        </div>
    </div>
</x-app-layout>



