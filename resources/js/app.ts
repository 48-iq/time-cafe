import { createInertiaApp } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import AuthLayout from '@/layouts/AuthLayout.vue';
import PublicLayout from '@/layouts/PublicLayout.vue';
import SettingsLayout from '@/layouts/settings/Layout.vue';
import { initializeFlashToast } from '@/lib/flashToast';

const appName = import.meta.env.VITE_APP_NAME || 'Laravel';

createInertiaApp({
    title: (title) => (title ? `${title} - ${appName}` : appName),
    layout: (name) => {
        switch (true) {
            case name === 'Welcome':
                return PublicLayout;
            case name.startsWith('auth/'):
                return AuthLayout;
            case name.startsWith('settings/'):
                return [AppLayout, SettingsLayout];
            case name.startsWith('rooms/'):
            case name.startsWith('profile/'):
            case name.startsWith('bookings/'):
            case name.startsWith('options/'):
            case name.startsWith('admin/'):
                return PublicLayout;
            default:
                return AppLayout;
        }
    },
    progress: {
        color: '#7C3AED',
    },
});

// This will listen for flash toast data from the server...
initializeFlashToast();
