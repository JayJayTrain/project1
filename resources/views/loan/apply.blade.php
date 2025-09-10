<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Apply for Loan
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 shadow sm:rounded-lg p-6">

                @if(session('success'))
                    <div class="mb-4 text-green-600">
                        {{ session('success') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('loan.store') }}" enctype="multipart/form-data">
                    @csrf

                    <!-- 1. Company & Contact Details -->
                    <div>
                        <h3 class="text-xl font-semibold mb-4 text-gray-800">1. Company & Contact Details</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <input type="text" name="legal_name" placeholder="Legal Name of Entity" class="border p-3 rounded w-full">
                            <select name="business_type" class="border p-3 rounded w-full">
                                <option value="">-- Business Type --</option>
                                <option>Public Hospital</option>
                                <option>Private Hospital</option>
                                <option>Retail Pharmacy</option>
                                <option>Clinic Chain</option>
                                <option>Rural Clinic</option>
                                <option>Distributor</option>
                            </select>
                            <input type="text" name="registration_number" placeholder="Registration Number" class="border p-3 rounded w-full">
                            <input type="text" name="address" placeholder="Physical Address & Branch Locations" class="border p-3 rounded w-full">
                            <input type="text" name="region" placeholder="Region (e.g. Nairobi, Mombasa)" class="border p-3 rounded w-full">
                            <input type="text" name="contact_person" placeholder="Primary Contact Person (Name)" class="border p-3 rounded w-full">
                            <input type="text" name="contact_role" placeholder="Role/Position" class="border p-3 rounded w-full">
                            <input type="text" name="contact_phone" placeholder="Phone Number" class="border p-3 rounded w-full">
                            <input type="email" name="contact_email" placeholder="Email Address" class="border p-3 rounded w-full">
                        </div>
                    </div>

                    <!-- 2. Business Profile -->
                    <div>
                        <h3 class="text-xl font-semibold mb-4 text-gray-800">2. Business Profile</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <input type="number" name="years_operation" placeholder="Years in Operation" class="border p-3 rounded w-full">
                            <input type="number" name="staff_count" placeholder="Number of Staff" class="border p-3 rounded w-full">
                            <select name="ownership_type" class="border p-3 rounded w-full">
                                <option value="">-- Ownership Type --</option>
                                <option>Individual</option>
                                <option>Partnership</option>
                                <option>Corporate</option>
                                <option>Government</option>
                            </select>
                            <input type="text" name="parent_company" placeholder="Associated/Parent Companies (if any)" class="border p-3 rounded w-full">
                            <textarea name="suppliers" placeholder="Existing Suppliers & Trade References" class="border p-3 rounded w-full"></textarea>
                        </div>
                    </div>

                    <!-- 3. Financial Indicators -->
                    <div>
                        <h3 class="text-xl font-semibold mb-4 text-gray-800">3. Financial Indicators</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <input type="number" name="annual_revenue" placeholder="Annual Revenue (KES)" class="border p-3 rounded w-full">
                            <input type="number" name="avg_monthly_purchases" placeholder="Average Monthly Pharmaceutical Purchases (KES)" class="border p-3 rounded w-full">
                            <input type="number" name="largest_invoice" placeholder="Largest Single Invoice (KES)" class="border p-3 rounded w-full">
                            <input type="text" name="bank_account" placeholder="Bank Account Details" class="border p-3 rounded w-full">
                            <input type="text" name="tax_certificate" placeholder="Tax Compliance Certificate No." class="border p-3 rounded w-full">
                        </div>
                    </div>

                    <!-- 4. Payment Behavior & Credit History -->
                    <div>
                        <h3 class="text-xl font-semibold mb-4 text-gray-800">4. Payment Behavior & Credit History</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <input type="number" name="current_credit_limit" placeholder="Current Credit Limit with Supplier (if renewing)" class="border p-3 rounded w-full">
                            <input type="number" name="requested_credit_limit" placeholder="Requested Credit Limit (KES)" class="border p-3 rounded w-full">
                            <input type="number" name="avg_payment_period" placeholder="Average Payment Period (days)" class="border p-3 rounded w-full">
                            <textarea name="past_defaults" placeholder="Past Defaults / Bounced Cheques / Restructuring" class="border p-3 rounded w-full"></textarea>
                            <textarea name="trade_references" placeholder="Trade References Contact Details" class="border p-3 rounded w-full"></textarea>
                        </div>
                    </div>

                    <!-- 5. Credit Request Details -->
                    <div>
                        <h3 class="text-xl font-semibold mb-4 text-gray-800">5. Credit Request Details</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <input type="number" name="credit_amount" placeholder="Amount of Credit Requested" class="border p-3 rounded w-full">
                            <select name="payment_terms" class="border p-3 rounded w-full">
                                <option value="">-- Preferred Payment Terms --</option>
                                <option>30 Days</option>
                                <option>60 Days</option>
                                <option>90 Days</option>
                            </select>
                        </div>
                    </div>

                    <div class="mt-6">
                        <x-primary-button>Submit Application</x-primary-button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
