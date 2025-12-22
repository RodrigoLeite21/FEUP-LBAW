@extends('layouts.app')

@section('title', 'Terms of Service – Fundly')

@section('content')
<div class="max-w-4xl mx-auto">
    <h1 class="text-3xl font-bold mb-6">Terms of Service</h1>
    
    <div class="bg-white space-y-6">
        <p class="text-sm text-gray-500">Last updated: {{ date('F d, Y') }}</p>

        <section>
            <h2 class="text-xl font-bold text-gray-900 mb-3">1. Acceptance of Terms</h2>
            <p class="text-gray-700 leading-relaxed">
                By accessing and using Fundly, you accept and agree to be bound by these Terms of Service. 
                If you do not agree to these terms, please do not use our platform.
            </p>
        </section>

        <section>
            <h2 class="text-xl font-bold text-gray-900 mb-3">2. User Accounts</h2>
            <p class="text-gray-700 leading-relaxed mb-2">
                To use certain features of Fundly, you must register for an account. You agree to:
            </p>
            <ul class="list-disc list-inside text-gray-700 space-y-1 ml-4">
                <li>Provide accurate and complete information</li>
                <li>Maintain the security of your account credentials</li>
                <li>Notify us immediately of any unauthorized use</li>
                <li>Be responsible for all activities under your account</li>
            </ul>
        </section>

        <section>
            <h2 class="text-xl font-bold text-gray-900 mb-3">3. Campaign Guidelines</h2>
            <p class="text-gray-700 leading-relaxed mb-2">
                Campaign creators must:
            </p>
            <ul class="list-disc list-inside text-gray-700 space-y-1 ml-4">
                <li>Provide honest and accurate information about their campaign</li>
                <li>Set realistic funding goals and deadlines</li>
                <li>Use funds only for the stated campaign purpose</li>
                <li>Keep contributors updated on campaign progress</li>
                <li>Not create campaigns for prohibited activities</li>
            </ul>
        </section>

        <section>
            <h2 class="text-xl font-bold text-gray-900 mb-3">4. Contributions</h2>
            <p class="text-gray-700 leading-relaxed">
                All contributions are final once a campaign reaches its goal. If a campaign does not reach its 
                funding goal by the deadline or is canceled, all contributions will be automatically refunded. 
                Contributors cannot contribute to campaigns they manage.
            </p>
        </section>

        <section>
            <h2 class="text-xl font-bold text-gray-900 mb-3">5. Refund Policy</h2>
            <p class="text-gray-700 leading-relaxed">
                Refunds are automatically processed when:
            </p>
            <ul class="list-disc list-inside text-gray-700 space-y-1 ml-4">
                <li>A campaign fails to reach its funding goal by the deadline</li>
                <li>A campaign is canceled by the creator</li>
                <li>A campaign is removed for violating our terms</li>
            </ul>
        </section>

        <section>
            <h2 class="text-xl font-bold text-gray-900 mb-3">6. Prohibited Activities</h2>
            <p class="text-gray-700 leading-relaxed mb-2">
                Users may not:
            </p>
            <ul class="list-disc list-inside text-gray-700 space-y-1 ml-4">
                <li>Create fraudulent or misleading campaigns</li>
                <li>Use the platform for illegal activities</li>
                <li>Harass or abuse other users</li>
                <li>Attempt to manipulate the platform or its users</li>
                <li>Violate intellectual property rights</li>
            </ul>
        </section>

        <section>
            <h2 class="text-xl font-bold text-gray-900 mb-3">7. Content Ownership</h2>
            <p class="text-gray-700 leading-relaxed">
                You retain ownership of content you post on Fundly. By posting content, you grant us a 
                license to use, display, and distribute your content on our platform.
            </p>
        </section>

        <section>
            <h2 class="text-xl font-bold text-gray-900 mb-3">8. Limitation of Liability</h2>
            <p class="text-gray-700 leading-relaxed">
                Fundly is a platform that connects campaign creators with contributors. We are not responsible 
                for the success or failure of campaigns, nor for disputes between creators and contributors. 
                We do not guarantee that campaigns will be successful or that funds will be used as stated.
            </p>
        </section>

        <section>
            <h2 class="text-xl font-bold text-gray-900 mb-3">9. Termination</h2>
            <p class="text-gray-700 leading-relaxed">
                We reserve the right to suspend or terminate accounts that violate these terms. Users may 
                delete their accounts at any time, though their contributions and comments will remain visible.
            </p>
        </section>

        <section>
            <h2 class="text-xl font-bold text-gray-900 mb-3">10. Changes to Terms</h2>
            <p class="text-gray-700 leading-relaxed">
                We may update these Terms of Service periodically. Continued use of the platform after 
                changes constitutes acceptance of the updated terms.
            </p>
        </section>

        <section>
            <h2 class="text-xl font-bold text-gray-900 mb-3">11. Contact</h2>
            <p class="text-gray-700 leading-relaxed">
                If you have questions about these terms, please <a href="{{ route('contact') }}" class="text-green-800 hover:underline">contact us</a>.
            </p>
        </section>
    </div>
</div>
@endsection
