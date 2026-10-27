/*
 * Application Inertia/Vue du kit de démarrage — DÉSACTIVÉE.
 *
 * La connexion, l'inscription, le tableau de bord et les réglages du kit sont désactivés
 * (config/fortify.php, FortifyServiceProvider : Fortify::ignoreRoutes(), routes/web.php) :
 * l'administration est celle de la v3 (/admin, Blade + AdminLTE, resources/js/admin.js).
 * Sans ces routes, Wayfinder ne génère plus resources/js/routes/{login,register,dashboard,…}
 * que les pages et layouts Vue importent : les charger ferait échouer « npm run build ».
 * Aucune page Inertia n'est servie ; ce fichier reste une entrée de vite.config.ts.
 *
 * Pour réactiver le kit : réactiver ses routes, puis remplacer ce fichier par le code
 * d'origine ci-dessous (décommenté).
 *
 * --- Code d'origine ---
 *
 * import { createInertiaApp } from '@inertiajs/vue3';
 * import { initializeTheme } from '@/composables/useAppearance';
 * import AppLayout from '@/layouts/AppLayout.vue';
 * import AuthLayout from '@/layouts/AuthLayout.vue';
 * import SettingsLayout from '@/layouts/settings/Layout.vue';
 * import { initializeFlashToast } from '@/lib/flashToast';
 *
 * const appName = import.meta.env.VITE_APP_NAME || 'Laravel';
 *
 * void createInertiaApp({
 *     title: (title) => (title ? `${title} - ${appName}` : appName),
 *     layout: (name) => {
 *         switch (true) {
 *             case name === 'Welcome':
 *                 return null;
 *             case name.startsWith('auth/'):
 *                 return AuthLayout;
 *             case name.startsWith('settings/'):
 *                 return [AppLayout, SettingsLayout];
 *             default:
 *                 return AppLayout;
 *         }
 *     },
 *     withApp: (app) => {
 *         app.directive('focus', {
 *             mounted: (el: HTMLElement, shouldFocus) => {
 *                 if (shouldFocus.value !== false) {
 *                     el.focus();
 *                 }
 *             },
 *         });
 *     },
 *     progress: {
 *         color: '#4B5563',
 *     },
 * });
 *
 * // This will set light / dark mode on page load...
 * initializeTheme();
 *
 * // This will listen for flash toast data from the server...
 * initializeFlashToast();
 */

export {};
