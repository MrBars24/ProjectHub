import { createRouter, createWebHistory } from 'vue-router';
import AppLayout from '../components/AppLayout.vue';
import LoginView from '../components/LoginView.vue';
import ProjectsView from '../components/ProjectsView.vue';
// Create dummy components for the other routes if they don't exist yet
const DashboardView = { template: '<div>Dashboard Content</div>' };
const SettingsView = { template: '<div>Settings Content</div>' };

const routes = [
    {
        path: '/login',
        name: 'Login',
        component: LoginView,
        meta: { title: 'Sign In' }
    },
    {
        path: '/',
        component: AppLayout, // Parent layout component
        meta: { requiresAuth: true },
        children: [
            {
                path: '',
                redirect: '/dashboard' // Redirect root to dashboard
            },
            {
                path: 'dashboard',
                name: 'Dashboard',
                component: DashboardView,
                meta: { title: 'Dashboard Overview' }
            },
            {
                path: 'projects',
                name: 'Projects',
                component: ProjectsView,
                meta: { title: 'Project Management' }
            },
            {
                path: 'settings',
                name: 'Settings',
                component: SettingsView,
                meta: { title: 'Account Settings' }
            }
        ]
    }
];

const router = createRouter({
    history: createWebHistory(),
    routes,
});

// Simple Navigation Guard (keep from previous step)
router.beforeEach((to, from, next) => {
    const isAuthenticated = !!localStorage.getItem('access_token');
    if (to.meta.requiresAuth && !isAuthenticated) {
        next('/login');
    } else {
        next();
    }
});

export default router;