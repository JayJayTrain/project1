<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Credit Applications
        </h2>
    </x-slot>

                <!-- Loan Applications Table -->
                <div class="bg-white shadow-sm sm:rounded-lg p-6 mt-6">
                    <h3 class="text-lg font-bold mb-4">Credit Evaluation Table</h3>
                    <table class="min-w-full border border-gray-300">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="border px-4 py-2">ID</th>
                                <th class="border px-4 py-2">Applicant</th>
                                <th class="border px-4 py-2">Amount</th>
                                <th class="border px-4 py-2">Submitted At</th>
                                <th class="border px-4 py-2">Action</th>
                                <th class="border px-4 py-2">Evaluate</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($applications as $app)
                                <tr>
                                    <td class="border px-4 py-2">{{ $app->id }}</td>
                                    <td class="border px-4 py-2">{{ $app->legal_name }}</td>
                                    <td class="border px-4 py-2">{{ $app->credit_amount }}</td>
                                    <td class="border px-4 py-2">{{ $app->created_at->format('Y-m-d') }}</td>

                                    <!-- Action column: Details -->
                                    <td class="border px-4 py-2">
                                        <button 
                                            onclick="openModal({{ json_encode($app) }})" 
                                            class="bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded">
                                            Details
                                        </button>
                                    </td>

                                    <!-- Evaluate column -->
                                    <td class="border px-4 py-2">
                                        <form method="POST" action="{{ route('loan.evaluate', $app->id) }}">
                                            @csrf
                                            <button 
                                                type="submit" 
                                                class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded">
                                                Evaluate
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Evaluated Applications Table -->
                <div class="bg-white shadow-sm sm:rounded-lg p-6 mt-6">
                    <h3 class="text-lg font-bold mb-4">Credit Evaluation Results</h3>
                    <table class="min-w-full border border-gray-300">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="border px-4 py-2">ID</th>
                                <th class="border px-4 py-2">Applicant</th>
                                <th class="border px-4 py-2">Amount</th>
                                <th class="border px-4 py-2">Submitted At</th>
                                <th class="border px-4 py-2">Decision</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($applications->whereNotNull('status') as $app)
                                <tr>
                                    <td class="border px-4 py-2">{{ $app->id }}</td>
                                    <td class="border px-4 py-2">{{ $app->legal_name }}</td>
                                    <td class="border px-4 py-2">{{ $app->credit_amount }}</td>
                                    <td class="border px-4 py-2">{{ $app->created_at->format('Y-m-d') }}</td>
                                    <td class="border px-4 py-2">
                                        @if ($app->status == 'Approved')
                                            <span class="bg-green-200 text-green-800 px-2 py-1 rounded">Approved</span>
                                        @elseif ($app->status == 'Rejected')
                                            <span class="bg-red-200 text-red-800 px-2 py-1 rounded">Rejected</span>
                                        @else
                                            <span class="bg-yellow-200 text-yellow-800 px-2 py-1 rounded">Under Review</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>


                <!-- Modal -->
                <style>
                #detailsModal {
                    display: none;
                    position: fixed;
                    inset: 0;
                    background: rgba(0,0,0,.5);
                    z-index: 1000;
                    align-items: center;
                    justify-content: center;
                }
                #detailsModal .modal-card {
                    background: #fff;
                    border-radius: 12px;
                    padding: 24px;
                    width: min(800px, 92vw);
                    max-height: 90vh;
                    overflow: auto;
                    box-shadow: 0 10px 30px rgba(0,0,0,.2);
                }
                #detailsModal h2 { margin: 0 0 12px; }
                #detailsModal table { width: 100%; border-collapse: collapse; font-size: 14px; }
                #detailsModal td { border: 1px solid #e5e7eb; padding: 8px 12px; vertical-align: top; }
                #detailsModal td:first-child { width: 40%; font-weight: 600; background: #f9fafb; }
                .btn-close {
                    background: #ef4444; color: #fff; border: 0; padding: 8px 14px; border-radius: 8px;
                    cursor: pointer;
                }
                </style>

                <div id="detailsModal">
                    <div class="modal-card">
                        <h2 class="text-xl font-bold mb-2">Application Details</h2>
                        <table>
                            <tbody>
                                <!-- Exclude table columns (Legal Name, Business Type, Region, Phone, Submitted At) -->
                                <tr><td>Registration Number</td><td id="modalRegNumber"></td></tr>
                                <tr><td>Address</td><td id="modalAddress"></td></tr>
                                <tr><td>Contact Person</td><td id="modalContactPerson"></td></tr>
                                <tr><td>Contact Role</td><td id="modalContactRole"></td></tr>
                                <tr><td>Email</td><td id="modalContactEmail"></td></tr>

                                <tr><td>Years in Operation</td><td id="modalYearsOperation"></td></tr>
                                <tr><td>Staff Count</td><td id="modalStaffCount"></td></tr>
                                <tr><td>Ownership Type</td><td id="modalOwnershipType"></td></tr>
                                <tr><td>Parent Company</td><td id="modalParentCompany"></td></tr>
                                <tr><td>Suppliers</td><td id="modalSuppliers"></td></tr>

                                <tr><td>Annual Revenue</td><td id="modalAnnualRevenue"></td></tr>
                                <tr><td>Avg Monthly Purchases</td><td id="modalAvgPurchases"></td></tr>
                                <tr><td>Largest Invoice</td><td id="modalLargestInvoice"></td></tr>
                                <tr><td>Bank Account</td><td id="modalBankAccount"></td></tr>
                                <tr><td>Tax Certificate</td><td id="modalTaxCertificate"></td></tr>

                                <tr><td>Current Credit Limit</td><td id="modalCurrentCreditLimit"></td></tr>
                                <tr><td>Requested Credit Limit</td><td id="modalRequestedCreditLimit"></td></tr>
                                <tr><td>Avg Payment Period (days)</td><td id="modalAvgPaymentPeriod"></td></tr>
                                <tr><td>Past Defaults</td><td id="modalPastDefaults"></td></tr>
                                <tr><td>Trade References</td><td id="modalTradeReferences"></td></tr>

                                <tr><td>Credit Amount</td><td id="modalCreditAmount"></td></tr>
                                <tr><td>Payment Terms</td><td id="modalPaymentTerms"></td></tr>
                            </tbody>
                        </table>

                        <div style="margin-top: 12px; text-align: right;">
                            <button class="btn-close" onclick="closeModal()">Close</button>
                        </div>
                    </div>
                </div>

                <script>
                function openModal(app) {
                    // Fill modal fields except table columns
                    document.getElementById('modalRegNumber').innerText         = app.registration_number ?? '-';
                    document.getElementById('modalAddress').innerText           = app.address ?? '-';
                    document.getElementById('modalContactPerson').innerText     = app.contact_person ?? '-';
                    document.getElementById('modalContactRole').innerText       = app.contact_role ?? '-';
                    document.getElementById('modalContactEmail').innerText      = app.contact_email ?? '-';

                    document.getElementById('modalYearsOperation').innerText    = app.years_operation ?? '-';
                    document.getElementById('modalStaffCount').innerText        = app.staff_count ?? '-';
                    document.getElementById('modalOwnershipType').innerText     = app.ownership_type ?? '-';
                    document.getElementById('modalParentCompany').innerText     = app.parent_company ?? '-';
                    document.getElementById('modalSuppliers').innerText         = app.suppliers ?? '-';

                    document.getElementById('modalAnnualRevenue').innerText     = app.annual_revenue ?? '-';
                    document.getElementById('modalAvgPurchases').innerText      = app.avg_monthly_purchases ?? '-';
                    document.getElementById('modalLargestInvoice').innerText    = app.largest_invoice ?? '-';
                    document.getElementById('modalBankAccount').innerText       = app.bank_account ?? '-';
                    document.getElementById('modalTaxCertificate').innerText    = app.tax_certificate ?? '-';

                    document.getElementById('modalCurrentCreditLimit').innerText  = app.current_credit_limit ?? '-';
                    document.getElementById('modalRequestedCreditLimit').innerText= app.requested_credit_limit ?? '-';
                    document.getElementById('modalAvgPaymentPeriod').innerText    = app.avg_payment_period ?? '-';
                    document.getElementById('modalPastDefaults').innerText        = app.past_defaults ?? '-';
                    document.getElementById('modalTradeReferences').innerText     = app.trade_references ?? '-';

                    document.getElementById('modalCreditAmount').innerText      = app.credit_amount ?? '-';
                    document.getElementById('modalPaymentTerms').innerText      = app.payment_terms ?? '-';

                    // Show modal
                    const modal = document.getElementById('detailsModal');
                    modal.style.display = 'flex';

                    // Close when clicking outside
                    modal.addEventListener('click', (e) => {
                        if (e.target === modal) closeModal();
                    }, { once: true });

                    // Close with ESC
                    document.addEventListener('keydown', escHandler, { once: true });
                    function escHandler(evt) { if (evt.key === 'Escape') closeModal(); }
                }

                function closeModal() {
                    document.getElementById('detailsModal').style.display = 'none';
                }
                </script>

            </div>
        </div>
    </div>
</x-app-layout>

