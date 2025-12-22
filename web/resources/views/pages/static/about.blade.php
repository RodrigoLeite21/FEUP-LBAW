@extends('layouts.app')

@section('title', 'About us – Fundly')

@section('content')
<div class="max-w-4xl mx-auto">
    <h1 class="text-3xl font-bold mb-6">About Fundly</h1>
    
    <div class="bg-white space-y-8">
        <section>
            <h2 class="text-2xl font-bold text-gray-900 mb-4">Our Mission</h2>
            <p class="text-gray-700 leading-relaxed">
                Fundly is a crowdfunding platform dedicated to bringing creative projects and innovative ideas to life. 
                We believe in the power of community support and provide creators with the tools they need to turn 
                their visions into reality.
            </p>
        </section>

        <section>
            <h2 class="text-2xl font-bold text-gray-900 mb-4">How It Works</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="text-center">
                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-3">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-green-800" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                        </svg>
                    </div>
                    <h3 class="font-semibold text-gray-900 mb-2">Create Campaign</h3>
                    <p class="text-sm text-gray-600">Set up your campaign with a funding goal and deadline</p>
                </div>
                <div class="text-center">
                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-3">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-green-800" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                    <h3 class="font-semibold text-gray-900 mb-2">Get Support</h3>
                    <p class="text-sm text-gray-600">Share your campaign and receive contributions from backers</p>
                </div>
                <div class="text-center">
                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-3">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-green-800" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>
                    <h3 class="font-semibold text-gray-900 mb-2">Bring It to Life</h3>
                    <p class="text-sm text-gray-600">Reach your goal and make your project a reality</p>
                </div>
            </div>
        </section>

        <section>
            <h2 class="text-2xl font-bold text-gray-900 mb-4">Why Choose Fundly</h2>
            <ul class="space-y-3">
                <li class="flex items-start gap-3">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-green-800 shrink-0 mt-0.5" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                    </svg>
                    <div>
                        <h3 class="font-semibold text-gray-900">Community-Driven</h3>
                        <p class="text-gray-600 text-sm">Connect with supporters who believe in your vision</p>
                    </div>
                </li>
                <li class="flex items-start gap-3">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-green-800 shrink-0 mt-0.5" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                    </svg>
                    <div>
                        <h3 class="font-semibold text-gray-900">Transparent Process</h3>
                        <p class="text-gray-600 text-sm">Clear terms and automatic refunds if goals aren't met</p>
                    </div>
                </li>
                <li class="flex items-start gap-3">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-green-800 shrink-0 mt-0.5" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                    </svg>
                    <div>
                        <h3 class="font-semibold text-gray-900">Easy to Use</h3>
                        <p class="text-gray-600 text-sm">Simple campaign creation and management tools</p>
                    </div>
                </li>
                <li class="flex items-start gap-3">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-green-800 shrink-0 mt-0.5" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                    </svg>
                    <div>
                        <h3 class="font-semibold text-gray-900">Collaborative Management</h3>
                        <p class="text-gray-600 text-sm">Add team members to help manage your campaign</p>
                    </div>
                </li>
            </ul>
        </section>

        <section>
            <h2 class="text-2xl font-bold text-gray-900 mb-4">Get Started</h2>
            <p class="text-gray-700 mb-4">
                Ready to launch your campaign? Join thousands of creators who have successfully funded their projects on Fundly.
            </p>
            <div class="flex gap-4">
                @auth
                    <a href="{{ route('campaigns.create') }}" 
                        class="px-6 py-3 bg-green-800 text-white font-medium rounded-lg hover:bg-green-900 transition-colors">
                        Start a Campaign
                    </a>
                @else
                    <a href="{{ route('register') }}" 
                        class="px-6 py-3 bg-green-800 text-white font-medium rounded-lg hover:bg-green-900 transition-colors">
                        Sign Up
                    </a>
                @endauth
                <a href="{{ route('campaigns.index') }}" 
                    class="px-6 py-3 bg-white border border-gray-300 text-gray-700 font-medium rounded-lg hover:bg-gray-50 transition-colors">
                    Browse Campaigns
                </a>
            </div>
        </section>
    </div>
</div>
@endsection
