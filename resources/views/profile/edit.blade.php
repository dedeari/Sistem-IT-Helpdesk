<x-app-layout>
    <x-slot name="title">Profile Settings</x-slot>

    <div class="space-y-6">
        <!-- Header -->
        <div>
            <h2 class="text-2xl font-bold text-gray-900">Profile Settings</h2>
            <p class="mt-1 text-sm text-gray-600">
                Kelola informasi profil dan pengaturan akun Anda
            </p>
        </div>

        <div class="space-y-6">
            <!-- Update Profile Information -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <livewire:profile.update-profile-information-form />
            </div>

            <!-- Update Password -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <livewire:profile.update-password-form />
            </div>

            <!-- Delete Account -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <livewire:profile.delete-user-form />
            </div>
        </div>
    </div>
</x-app-layout>