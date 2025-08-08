<x-guest-layout>
    <div class="bg-white">
        <section class="bg-indigo-600 text-white py-12 sm:py-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <h1 class="text-3xl sm:text-4xl font-bold">{{ __('messages.about_us') }}</h1>
                <p class="mt-2 text-lg">{{ __('messages.learn_more_dashboard') }}</p>
            </div>
        </section>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-12">
            <section>
                <h2 class="text-2xl font-bold mb-4">{{ __('messages.about_project') }}</h2>
                <p class="text-gray-700">
                    {{ __('messages.project_description') }}
                </p>
            </section>

            <section>
                <h2 class="text-2xl font-bold mb-4">{{ __('messages.about_developer') }}</h2>
                <p class="text-gray-700">
                    {{ __('messages.developer_description') }}
                </p>
            </section>

            <section>
                <h2 class="text-2xl font-bold mb-4">{{ __('messages.about_company') }}</h2>
                <p class="text-gray-700 mb-6">
                    {{ __('messages.company_description') }}
                </p>
                
                <div class="mt-6 p-4 bg-gray-50 rounded-lg">
                    <h3 class="text-lg font-semibold mb-3 text-gray-800">{{ __('messages.contact_us') }}</h3>
                    <div class="space-y-2 text-gray-600">
                        <p><span class="font-medium">📧 {{ __('messages.email') }}:</span> info@unionhook.com</p>
                        <p><span class="font-medium">📞 {{ __('messages.phone') }}:</span> +93 789409014</p>
                        <p><span class="font-medium">🌐 {{ __('messages.website') }}:</span> www.toptargettechnology.com / unionhook.com</p>
                    </div>
                </div>
            </section>
        </div>
    </div>
</x-guest-layout>
