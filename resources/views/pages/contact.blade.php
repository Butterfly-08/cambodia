<x-layouts.app :title="__('app.nav.support')" description="Contact our donor support team for receipt corrections, refund requests, or general inquiries.">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <x-breadcrumb :items="[__('app.nav.support') => null]" />

        <div class="card-sacred p-6 sm:p-10">
            <h1 class="font-display text-3xl sm:text-4xl font-bold text-[#231F20]">Donor Support & Inquiries</h1>
            <p class="text-sm text-[#5C534E] mt-2">
                Reach us at <strong>{{ config('temple.brand.support_email') }}</strong> or submit the form below for receipt corrections, refund inquiries, or temple information updates.
            </p>

            <form method="POST" action="{{ route('contact.submit') }}" class="mt-6 space-y-4">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="name" class="block text-xs font-semibold mb-1">Full Name *</label>
                        <input type="text" id="name" name="name" required class="input-field text-sm" value="{{ old('name', auth()->user()?->name) }}">
                    </div>
                    <div>
                        <label for="email" class="block text-xs font-semibold mb-1">Email Address *</label>
                        <input type="email" id="email" name="email" required class="input-field text-sm" value="{{ old('email', auth()->user()?->email) }}">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="category" class="block text-xs font-semibold mb-1">Topic *</label>
                        <select id="category" name="category" required class="input-field text-sm">
                            <option value="general">General Inquiry</option>
                            <option value="receipt_correction">Receipt Correction</option>
                            <option value="refund_request">Refund / Duplicate Charge</option>
                            <option value="temple_info_report">Temple Information Update</option>
                        </select>
                    </div>
                    <div>
                        <label for="donation_reference" class="block text-xs font-semibold mb-1">Donation Reference (Optional)</label>
                        <input type="text" id="donation_reference" name="donation_reference" placeholder="ORD-YYYYMMDD-XXXXXX" class="input-field text-sm" value="{{ old('donation_reference') }}">
                    </div>
                </div>

                <div>
                    <label for="subject" class="block text-xs font-semibold mb-1">Subject *</label>
                    <input type="text" id="subject" name="subject" required class="input-field text-sm" value="{{ old('subject') }}">
                </div>

                <div>
                    <label for="message" class="block text-xs font-semibold mb-1">Message *</label>
                    <textarea id="message" name="message" rows="5" required class="input-field text-sm">{{ old('message') }}</textarea>
                </div>

                <button type="submit" class="btn btn-primary">Send Support Request</button>
            </form>
        </div>
    </div>
</x-layouts.app>

