@extends('layouts.app')

@section('title', 'FAQ – Fundly')

@section('content')
<div class="max-w-4xl mx-auto">
    <h1 class="text-3xl font-bold mb-6">Frequently Asked Questions</h1>
    
    <div class="bg-white border border-gray-300 shadow rounded-lg">
        <div class="divide-y divide-gray-200">
            <details class="group p-6 cursor-pointer">
                <summary class="flex items-center justify-between font-semibold text-gray-900 list-none">
                    <span>How do I create a campaign?</span>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-500 group-open:rotate-180 transition-transform" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                    </svg>
                </summary>
                <p class="mt-4 text-gray-600 text-sm leading-relaxed">
                    To create a campaign, you need to be registered and logged in. Click on "Start a Campaign" and fill in the required information including title, description, funding goal, deadline, and category. You can also upload images to showcase your project.
                </p>
            </details>

            <details class="group p-6 cursor-pointer">
                <summary class="flex items-center justify-between font-semibold text-gray-900 list-none">
                    <span>What happens if my campaign doesn't reach its goal?</span>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-500 group-open:rotate-180 transition-transform" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                    </svg>
                </summary>
                <p class="mt-4 text-gray-600 text-sm leading-relaxed">
                    If your campaign doesn't reach its funding goal by the deadline, all contributions will be automatically refunded to the backers. No funds will be collected, and you can start a new campaign with revised goals.
                </p>
            </details>

            <details class="group p-6 cursor-pointer">
                <summary class="flex items-center justify-between font-semibold text-gray-900 list-none">
                    <span>Can I make anonymous contributions?</span>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-500 group-open:rotate-180 transition-transform" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                    </svg>
                </summary>
                <p class="mt-4 text-gray-600 text-sm leading-relaxed">
                    Yes, when making a contribution you can check the "Make this contribution anonymous" option. Your name will not be displayed on the campaign page, and you'll appear as "Anonymous" to other users.
                </p>
            </details>

            <details class="group p-6 cursor-pointer">
                <summary class="flex items-center justify-between font-semibold text-gray-900 list-none">
                    <span>How do I add campaign managers?</span>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-500 group-open:rotate-180 transition-transform" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                    </svg>
                </summary>
                <p class="mt-4 text-gray-600 text-sm leading-relaxed">
                    Other users can request to become managers of your campaign. As the campaign creator, you'll receive notifications for these requests and can accept or reject them. Campaign managers can edit the campaign details and post updates to followers.
                </p>
            </details>

            <details class="group p-6 cursor-pointer">
                <summary class="flex items-center justify-between font-semibold text-gray-900 list-none">
                    <span>Can I save campaigns?</span>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-500 group-open:rotate-180 transition-transform" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                    </svg>
                </summary>
                <p class="mt-4 text-gray-600 text-sm leading-relaxed">
                    Yes, you can add campaigns to your favorites and receive updates. When you bookmark a campaign, you'll be notified when the campaign manager posts updates. You can view all your favorite campaigns by accessing the "My Saved Campaigns" on your Profile Menu.
                </p>
            </details>

            <details class="group p-6 cursor-pointer">
                <summary class="flex items-center justify-between font-semibold text-gray-900 list-none">
                    <span>What happens when a campaign reaches its goal?</span>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-500 group-open:rotate-180 transition-transform" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                    </svg>
                </summary>
                <p class="mt-4 text-gray-600 text-sm leading-relaxed">
                    When a campaign reaches its funding goal by the deadline, the campaign status changes to "completed" and the creator receives the funds. Contributors will not be refunded, and the campaign will continue to be visible on the platform.
                </p>
            </details>

            <details class="group p-6 cursor-pointer">
                <summary class="flex items-center justify-between font-semibold text-gray-900 list-none">
                    <span>Can campaign managers contribute to their own campaign?</span>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-500 group-open:rotate-180 transition-transform" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                    </svg>
                </summary>
                <p class="mt-4 text-gray-600 text-sm leading-relaxed">
                    No, campaign managers (including the creator) cannot contribute to their own campaigns. This policy ensures fairness and transparency in the crowdfunding process.
                </p>
            </details>

            <details class="group p-6 cursor-pointer">
                <summary class="flex items-center justify-between font-semibold text-gray-900 list-none">
                    <span>How do comments work?</span>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-500 group-open:rotate-180 transition-transform" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                    </svg>
                </summary>
                <p class="mt-4 text-gray-600 text-sm leading-relaxed">
                    Registered users can comment on campaign pages. You can edit or delete your own comments. If a user deletes their account, their comments remain visible but are attributed to "deleted user".
                </p>
            </details>

            <details class="group p-6 cursor-pointer">
                <summary class="flex items-center justify-between font-semibold text-gray-900 list-none">
                    <span>Can I edit or delete my campaign?</span>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-500 group-open:rotate-180 transition-transform" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                    </svg>
                </summary>
                <p class="mt-4 text-gray-600 text-sm leading-relaxed">
                    Campaign managers can edit campaign details like the title, description, and images. Only the campaign creator can delete a campaign. If a campaign is deleted or canceled, all contributions are automatically refunded.
                </p>
            </details>

            <details class="group p-6 cursor-pointer">
                <summary class="flex items-center justify-between font-semibold text-gray-900 list-none">
                    <span>How do I view my contribution history?</span>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-500 group-open:rotate-180 transition-transform" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                    </svg>
                </summary>
                <p class="mt-4 text-gray-600 text-sm leading-relaxed">
                    Go to your profile and click "View Contributions" to see all your past contributions. You can filter by active or refunded contributions and sort by date. Each contribution shows the campaign details and whether it was refunded.
                </p>
            </details>
        </div>
    </div>

    <div class="mt-6 bg-blue-50 border border-blue-200 rounded-lg p-6">
        <h2 class="font-semibold text-gray-900 mb-2">Still have questions?</h2>
        <p class="text-gray-700 text-sm">
            If you couldn't find the answer you were looking for, feel free to reach out to our support team or browse active campaigns to see how other creators are using Fundly.
        </p>
    </div>
</div>
@endsection
