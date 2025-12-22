@extends('layouts.app')

@section('title', 'Contact us – Fundly')

@section('content')
<div class="max-w-4xl mx-auto">
    <h1 class="text-3xl font-bold mb-6">Contact Us</h1>
    
    <div class="bg-white space-y-8">
        <h2 class="text-xl font-bold text-gray-900 mb-4">Get in Touch</h2>
        <p class="text-gray-700 mb-6">
            Have a question or need support? We're here to help. Reach out to us through any of the methods below.
        </p>

        <div class="space-y-6">
            <div class="flex items-start gap-3">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-green-800 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                </svg>
                <div>
                    <h3 class="font-semibold text-gray-900">Email</h3>
                    <a href="mailto:support@fundly.com" class="text-green-800 hover:underline">support@fundly.com</a>
                </div>
            </div>

            <div class="flex items-start gap-3">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-green-800 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
                <div>
                    <h3 class="font-semibold text-gray-900">Address</h3>
                    <p class="text-gray-600">
                        Rua Dr. Roberto Frias<br>
                        4200-465 Porto, Portugal
                    </p>
                </div>
            </div>

            <div class="flex items-start gap-3">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-green-800 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <div>
                    <h3 class="font-semibold text-gray-900">Support Hours</h3>
                    <p class="text-gray-600">
                        Monday - Friday: 9:00 AM - 6:00 PM<br>
                        Weekend: Closed
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-6 bg-blue-50 border border-blue-200 rounded-lg p-6">
        <h2 class="font-semibold text-gray-900 mb-2">Frequently Asked Questions</h2>
        <p class="text-gray-700 text-sm">
            Before contacting us, check our <a href="{{ route('faq') }}" class="text-green-800 hover:underline">FAQ page</a> 
            for answers to common questions about using Fundly.
        </p>
    </div>
</div>
@endsection
