// frontend/src/router.ts
import { renderLoginForm, renderRegisterForm, renderDashboard } from './auth.js'; // ✅ اضافه کردن .js برای سازگاری با مرورگر
export function initRouter(app) {
    const render = () => {
        const hash = window.location.hash;
        if (hash === '#register') {
            renderRegisterForm(app);
        }
        else if (hash === '#dashboard') {
            renderDashboard(app);
        }
        else {
            renderLoginForm(app);
        }
    };
    window.addEventListener('hashchange', render);
    render();
}
