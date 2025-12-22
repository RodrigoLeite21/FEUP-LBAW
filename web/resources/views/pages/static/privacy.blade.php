@extends('layouts.app')

@section('title', 'Privacy Policy – Fundly')

@section('content')
<div class="max-w-4xl mx-auto">
    <h1 class="text-3xl font-bold mb-6">Privacy Policy</h1>
    
    <div class="bg-white space-y-6">
        <p class="text-sm text-gray-500">Last updated: {{ date('F d, Y') }}</p>

        <section>
            <h2 class="text-xl font-bold text-gray-900 mb-3">1. Information We Collect</h2>
            <p class="text-gray-700 leading-relaxed mb-2">
                We collect information you provide directly to us, including:
            </p>
            <ul class="list-disc list-inside text-gray-700 space-y-1 ml-4">
                <li>Account information (name, username, email, password)</li>
                <li>Profile information (profile picture, bio)</li>
                <li>Campaign information (title, description, images, funding goals)</li>
                <li>Contribution information (amount, anonymous preference)</li>
                <li>Comments and interactions on campaigns</li>
            </ul>
        </section>

        <section>
            <h2 class="text-xl font-bold text-gray-900 mb-3">2. How We Use Your Information</h2>
            <p class="text-gray-700 leading-relaxed mb-2">
                We use the information we collect to:
            </p>
            <ul class="list-disc list-inside text-gray-700 space-y-1 ml-4">
                <li>Provide, maintain, and improve our services</li>
                <li>Process contributions and manage campaigns</li>
                <li>Send notifications about campaigns you saved</li>
                <li>Respond to your comments and questions</li>
                <li>Detect and prevent fraud or abuse</li>
                <li>Comply with legal obligations</li>
            </ul>
        </section>

        <section>
            <h2 class="text-xl font-bold text-gray-900 mb-3">3. Information Sharing</h2>
            <p class="text-gray-700 leading-relaxed">
                We do not sell your personal information. We may share your information:
            </p>
            <ul class="list-disc list-inside text-gray-700 space-y-1 ml-4">
                <li>With campaign creators (when you contribute, unless anonymous)</li>
                <li>When required by law or to protect rights and safety</li>
                <li>With service providers who assist in operating our platform</li>
                <li>In connection with a business transfer or acquisition</li>
            </ul>
        </section>

        <section>
            <h2 class="text-xl font-bold text-gray-900 mb-3">4. Public Information</h2>
            <p class="text-gray-700 leading-relaxed">
                Certain information is publicly visible on Fundly:
            </p>
            <ul class="list-disc list-inside text-gray-700 space-y-1 ml-4">
                <li>Campaign information and updates</li>
                <li>Public contributions (unless marked anonymous)</li>
                <li>Comments on campaigns</li>
                <li>Profile information you choose to share</li>
            </ul>
        </section>

        <section>
            <h2 class="text-xl font-bold text-gray-900 mb-3">5. Anonymous Contributions</h2>
            <p class="text-gray-700 leading-relaxed">
                When you make an anonymous contribution, your name will not be displayed publicly on the 
                campaign page. However, the campaign creator may still receive your information for 
                accounting and legal purposes.
            </p>
        </section>

        <section>
            <h2 class="text-xl font-bold text-gray-900 mb-3">6. Data Security</h2>
            <p class="text-gray-700 leading-relaxed">
                We implement appropriate security measures to protect your personal information. However, 
                no method of transmission over the internet is 100% secure, and we cannot guarantee 
                absolute security.
            </p>
        </section>

        <section>
            <h2 class="text-xl font-bold text-gray-900 mb-3">7. Cookies and Tracking</h2>
            <p class="text-gray-700 leading-relaxed">
                We use cookies and similar technologies to maintain your session, remember your preferences, 
                and analyze how you use our platform. You can control cookies through your browser settings.
            </p>
        </section>

        <section>
            <h2 class="text-xl font-bold text-gray-900 mb-3">8. Your Rights</h2>
            <p class="text-gray-700 leading-relaxed mb-2">
                You have the right to:
            </p>
            <ul class="list-disc list-inside text-gray-700 space-y-1 ml-4">
                <li>Access and update your personal information</li>
                <li>Delete your account (some content may remain)</li>
                <li>Opt out of promotional communications</li>
                <li>Request a copy of your data</li>
            </ul>
        </section>

        <section>
            <h2 class="text-xl font-bold text-gray-900 mb-3">9. Data Retention</h2>
            <p class="text-gray-700 leading-relaxed">
                We retain your information for as long as your account is active or as needed to provide 
                services. When you delete your account, some information may be retained for legal, 
                accounting, or security purposes. Your comments and contributions remain visible but are 
                attributed to "deleted user."
            </p>
        </section>

        <section>
            <h2 class="text-xl font-bold text-gray-900 mb-3">10. Children's Privacy</h2>
            <p class="text-gray-700 leading-relaxed">
                Fundly is not intended for users under the age of 13. We do not knowingly collect 
                information from children under 13.
            </p>
        </section>

        <section>
            <h2 class="text-xl font-bold text-gray-900 mb-3">11. Changes to Privacy Policy</h2>
            <p class="text-gray-700 leading-relaxed">
                We may update this Privacy Policy from time to time. We will notify you of significant 
                changes by posting the new policy on this page with an updated date.
            </p>
        </section>

        <section>
            <h2 class="text-xl font-bold text-gray-900 mb-3">12. Contact Us</h2>
            <p class="text-gray-700 leading-relaxed">
                If you have questions about this Privacy Policy, please <a href="{{ route('contact') }}" class="text-green-800 hover:underline">contact us</a>.
            </p>
        </section>
    </div>
</div>
@endsection
